<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use MathPHP\Finance;
use MathPHP\NumericalAnalysis\RootFinding\NewtonsMethod;

class BalancedAmortisationCalculator extends AmortisationCalculator
{
    public function __construct(
        public Input $input,
        ?Money $balancedPayment = null,
    ) {
        // If the balanced payment is zero, we need to convert it to null so we balance the payments
        if ($balancedPayment?->isZero()) {
            $balancedPayment = null;
        }

        parent::__construct(
            input: $this->input,
            balancedPayment: $balancedPayment ?: $this->balancePayments(),
        );

        $this->balanceLastPayment();
    }

    protected function calculateTotalAmountPayable(): void
    {
        $this->totalAmountPayable = $this->input->balloon->amount
            ->plus($this->balancedPayment->multipliedBy($this->periodCount))
            ->plus($this->additionalPayments->reduce(function (Money $carry, AdditionalPayment $additionalPayment) {
                return $additionalPayment->plusRegularPayment
                    ? $carry->plus($additionalPayment->amount)
                    : $carry->plus($additionalPayment->amount->minus($this->balancedPayment));
            }, Money::make(0)))
            // We must subtract a balanced payment amount for any $0 structured
            // payment that excludes the calculated scheduled payment amount.
            ->minus($this->additionalPayments->reduce(function (Money $carry, AdditionalPayment $additionalPayment) {
                if ($additionalPayment->amount->isZero() && $additionalPayment->plusRegularPayment === false) {
                    return $carry->plus($this->balancedPayment);
                }

                return $carry;
            }, Money::make(0)));
    }

    /**
     * The last payment of the schedule should be the balloon amount. Due to Satan himself (rounding)
     * this doesn't always end up when we balance the schedule with structured payments. To solve
     * this discrepancy, we calculate the delta of principal payments, and move it to interest.
     */
    private function balanceLastPayment(): void
    {
        $finalPayment = $this->hasAdditionalPayments() && $this->input->paymentTerm->isInAdvance()
            ? $this->schedule->firstWhere('period', $this->input->goalSeekTarget - 1)
            : $this->schedule->last();

        $this->schedule = match (true) {
            $this->input->paymentTerm->isInAdvance() => $this->balanceLastPaymentInAdvance($finalPayment),
            $this->input->paymentTerm->isInArrears() => $this->balanceLastPaymentInArrears($finalPayment),
        };
    }

    /**
     * Perform a numerical analysis on a standard amortisation schedule with
     * additional payments considered in order to dertermine the balanced
     * amount that results in the expected final baloon payment amount.
     */
    private function balancePayments(): Money
    {
        $standardPayment = Finance::pmt(
            $this->input->interestRatePerPeriod->toFloat(),
            $this->input->periods,
            $this->input->totalFinancedAmount->negated()->toFloat(),
            $this->input->balloon->amount->toFloat(),
            $this->input->paymentTerm->isInAdvance(),
        );

        $balancedPayment = NewtonsMethod::solve(
            function: fn ($balancedPayment, $input) => (new AmortisationCalculator(
                $input,
                Money::make($balancedPayment),
            ))->schedule->firstWhere('period', $this->input->goalSeekTarget)?->remainingPrincipal->toFloat(),
            args: [
                $standardPayment,
                $this->input,
            ],
            target: $this->input->goalSeekValue->toFloat(),
            tol: 0.95
        );

        return is_nan($balancedPayment) ? Money::make($standardPayment) : Money::make($balancedPayment);
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\ScheduledPayment>
     */
    private function balanceLastPaymentInAdvance(ScheduledPayment $finalPayment): Collection
    {
        if ($this->input->balloon->amount->isPositive()) {
            return $this->balanceLastPaymentInAdvanceWithBalloon($finalPayment);
        }

        $principalPaid = $this->schedule->reduce(function (Money $carry, ScheduledPayment $payment) {
            return $carry->plus($payment->principal);
        }, Money::make(0));

        $delta = $this->input->totalFinancedAmount->minus($principalPaid);
        $principal = $finalPayment->remainingPrincipal;
        $interest = $this->balancedPayment->minus($finalPayment->remainingPrincipal)->minus($delta);

        return $this->schedule->replace([$this->schedule->keys()->last() => new ScheduledPayment(
            period: $finalPayment->period + 1,
            date: $finalPayment->date,
            remainingPrincipal: Money::make(0),
            principal: $principal,
            interest: $interest,
            runningBalance: Money::make(0),
            amount: $finalPayment->amount,
            additionalPayment: $finalPayment->additionalPayment,
        )]);
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\ScheduledPayment>
     */
    private function balanceLastPaymentInArrears(ScheduledPayment $finalPayment): Collection
    {
        $principalPaid = $this->schedule->reduce(function (Money $carry, ScheduledPayment $payment) {
            return $carry->plus($payment->principal);
        }, Money::make(0));

        $delta = $this->input->totalFinancedAmount
            ->minus($this->input->balloon->amount)
            ->minus($principalPaid);

        return $this->schedule->replace([$this->schedule->keys()->last() => new ScheduledPayment(
            period: $finalPayment->period,
            date: $finalPayment->date,
            remainingPrincipal: $this->input->balloon->amount,
            principal: $finalPayment->principal->plus($delta),
            interest: $finalPayment->interest->minus($delta),
            runningBalance: $finalPayment->runningBalance,
            amount: $finalPayment->amount,
            additionalPayment: $finalPayment->additionalPayment,
        )]);
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\ScheduledPayment>
     */
    private function balanceLastPaymentInAdvanceWithBalloon(ScheduledPayment $finalPayment): Collection
    {
        $interest = $this->input->balloon->amount->minus($this->input->goalSeekValue);

        return $this->schedule->replace([$this->schedule->keys()->last() => new ScheduledPayment(
            period: $finalPayment->period + 1,
            date: $finalPayment->date,
            remainingPrincipal: Money::make(0),
            principal: $this->input->goalSeekValue,
            interest: $interest,
            runningBalance: Money::make(0),
            amount: $this->input->goalSeekValue->plus($interest),
            additionalPayment: $finalPayment->additionalPayment,
        )]);
    }
}
