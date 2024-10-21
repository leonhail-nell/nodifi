<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments;

use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use MathPHP\NumericalAnalysis\RootFinding\NewtonsMethod;

final class GoalSeekEffectiveRate
{
    /**
     * @return array{\Illuminate\Support\Collection<int, \App\Calculators\StructuredPayments\Data\ScheduledPayment>, \Brick\Math\BigDecimal}
     */
    public function __invoke(
        BalancedAmortisationCalculator $calculator,
        BigDecimal $startingRate,
    ): array {
        $effectiveRate = NewtonsMethod::solve(
            function: fn ($effectiveRate, $calculator) => (new CalculateEffectiveRate(
                schedule: $calculator->schedule,
                paymentFrequency: $calculator->input->paymentFrequency,
                paymentTerm: $calculator->input->paymentTerm,
                principal: $calculator->input->financedAmountExBrokerage,
                balance: $calculator->totalAmountPayable,
                balancedPayment: $calculator->balancedPayment,
                actualPaymentAmount: $calculator->actualPaymentAmount,
                annualEffectiveRate: $effectiveRate,
            ))->interest->toFloat(),
            args: [
                $startingRate->toFloat(),
                $calculator,
            ],
            target: 0,
            tol: 0.095
        );

        $effectiveRate = (is_nan($effectiveRate) ? $startingRate : BigDecimal::of($effectiveRate));

        return [
            (new CalculateEffectiveRate(
                schedule: $calculator->schedule,
                paymentFrequency: $calculator->input->paymentFrequency,
                paymentTerm: $calculator->input->paymentTerm,
                principal: $calculator->input->financedAmountExBrokerage,
                balance: $calculator->totalAmountPayable,
                balancedPayment: $calculator->balancedPayment,
                actualPaymentAmount: $calculator->actualPaymentAmount,
                annualEffectiveRate: $effectiveRate->toFloat(),
            ))->schedule,
            $effectiveRate->toScale(scale: AmortisationCalculator::SCALE, roundingMode: RoundingMode::HALF_EVEN),
        ];
    }
}
