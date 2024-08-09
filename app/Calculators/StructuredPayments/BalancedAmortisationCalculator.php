<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use App\Calculators\StructuredPayments\Data\AdditionalPayment;
use App\Calculators\StructuredPayments\Data\Input;
use App\Nodifi\Money\Money;
use MathPHP\Finance;
use MathPHP\NumericalAnalysis\RootFinding\NewtonsMethod;

class BalancedAmortisationCalculator extends AmortisationCalculator
{
    public function __construct(public Input $input)
    {
        parent::__construct(
            input: $this->input,
            balancedPayment: $this->balancePayments(),
        );
    }

    protected function calculateTotalAmountPayable(): void
    {
        $this->totalAmountPayable = $this->input->balloon->amount
            ->plus($this->balancedPayment->multipliedBy($this->periodCount))
            ->plus($this->balancedPayment)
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
            function: function ($balancedPayment, $input) {
                $last = new AmortisationCalculator($input, Money::make($balancedPayment));

                return $last->input->paymentTerm->isInArrears()
                    ? $last->schedule->last()->remainingPrincipal->toFloat()
                    : $last->schedule->last()->principal->toFloat();
            },
            args: [
                $standardPayment,
                $this->input,
            ],
            target: $this->input->goalSeekValue->toFloat(),
            tol: 0.95
        );

        return is_nan($balancedPayment) ? Money::make($standardPayment) : Money::make($balancedPayment);
    }
}
