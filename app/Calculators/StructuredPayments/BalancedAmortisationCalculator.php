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
use RuntimeException;

class BalancedAmortisationCalculator extends AmortisationCalculator
{
    public function __construct(
        public Input $input,
        ?Money $balancedPayment = null,
        public Money $adjustedBalancedPayment = new Money(0),
    ) {
        // If the balanced payment is zero, we need to convert it to null so we balance the payments
        if ($balancedPayment?->isZero()) {
            $balancedPayment = null;
        }

        parent::__construct(
            input: $this->input,
            balancedPayment: $balancedPayment ?: $this->balancePayments(),
            adjustedBalancedPayment: $adjustedBalancedPayment,
        );

        [$this->schedule, $this->effectiveRate] = (new GoalSeekEffectiveRate())($this, $this->effectiveRate);

        $this->balanceLastPayment();
    }

    protected function calculateTotalAmountPayable(): void
    {
        $this->totalAmountPayable = $this->input->balloon->amount
            ->plus($this->balancedPayment->multipliedBy($this->periodCount))
            ->plus($this->additionalPayments->reduce(function (Money $carry, AdditionalPayment $additionalPayment) {
                return Money::make($additionalPayment->plusRegularPayment
                    ? $carry->plus($additionalPayment->amount)
                    : $carry->plus($additionalPayment->amount->minus($this->balancedPayment))
                );
            }, Money::make(0)))
            // We must subtract a balanced payment amount for any $0 structured
            // payment that excludes the calculated scheduled payment amount.
            ->minus($this->additionalPayments->reduce(function (Money $carry, AdditionalPayment $additionalPayment) {
                if ($additionalPayment->amount->isZero() && $additionalPayment->plusRegularPayment === false) {
                    return Money::make($carry->plus($this->balancedPayment));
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
        $finalPayment = $this->schedule->firstWhere('period', $this->input->goalSeekTarget);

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

        $principalPaid = $this->principalPaid()->minus($finalPayment->principal);
        $principal = $this->input->financedAmountExBrokerage->minus($principalPaid);
        $interest = $this->balancedPayment->minus($principal);

        $lastKey = $this->schedule->keys()->last() ?? throw new RuntimeException('Payment schedule is empty.');

        return $this->schedule->replace([$lastKey => new ScheduledPayment(
            period: $finalPayment->period,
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
        $delta = $this->principalPaid()->minus($this->input->financedAmountExBrokerage);

        $lastKey = $this->schedule->keys()->last() ?? throw new RuntimeException('Payment schedule is empty.');

        return $this->schedule->replace([$lastKey => new ScheduledPayment(
            period: $finalPayment->period,
            date: $finalPayment->date,
            remainingPrincipal: Money::make(0),
            principal: $finalPayment->principal->minus($delta),
            interest: $finalPayment->interest->plus($delta),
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
        $principalPaid = $this->principalPaid()->minus($finalPayment->principal);
        $principal = $this->input->financedAmountExBrokerage->minus($principalPaid);
        $interest = $this->input->balloon->amount->minus($principal);

        $lastKey = $this->schedule->keys()->last() ?? throw new RuntimeException('Payment schedule is empty.');

        return $this->schedule->replace([$lastKey => new ScheduledPayment(
            period: $finalPayment->period,
            date: $finalPayment->date,
            remainingPrincipal: Money::make(0),
            principal: $principal,
            interest: $interest,
            runningBalance: Money::make(0),
            amount: $principal->plus($interest),
            additionalPayment: $finalPayment->additionalPayment,
        )]);
    }
}
