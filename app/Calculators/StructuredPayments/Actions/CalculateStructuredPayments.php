<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Actions;

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Data\Output;
use Brick\Math\RoundingMode;

class CalculateStructuredPayments
{
    public function __invoke(
        Input $input,
    ): Output {
        $calculator = new AmortisationCalculator($input);

        return new Output(
            effectiveRate: $effectiveRate = $calculator->effectiveRate
                ->multipliedBy(100)
                ->toScale(2, RoundingMode::HALF_EVEN)
                ->toFloat(),
            effectiveInterestRate: $effectiveRate,
            amountFinancedExBrokerage: $calculator->input->financedAmountExBrokerage,
            amountFinancedIncBrokerage: $calculator->input->totalFinancedAmount,
            totalAmountFinanced: $calculator->input->totalFinancedAmount,
            regularPayment: $calculator->standardPayment,
            totalAmountFinancedExBrokerage: $calculator->input->financedAmountExBrokerage,
            totalAmountFinancedIncBrokerage: $calculator->input->totalFinancedAmount,
            schedule: $calculator->schedule,
        );
    }
}
