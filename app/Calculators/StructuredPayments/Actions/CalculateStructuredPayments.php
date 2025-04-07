<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Actions;

use App\Calculators\StructuredPayments\AmortisationCalculator;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Data\Output;
use Brick\Math\RoundingMode;
use Illuminate\Support\Collection;

class CalculateStructuredPayments
{
    public function __invoke(
        Input $input,
        Collection $schedule = new Collection(),
    ): Output {
        $calculator = AmortisationCalculator::fromInput($input);

        return new Output(
            effectiveRate: $effectiveRate = $calculator->effectiveRate
                ->multipliedBy(100)
                ->toScale(2, RoundingMode::HALF_EVEN)
                ->toFloat(),
            effectiveInterestRate: $effectiveRate,
            amountFinancedExBrokerage: $calculator->input->financedAmountExBrokerage,
            amountFinancedIncBrokerage: $calculator->input->totalFinancedAmount,
            totalAmountFinanced: $calculator->input->totalFinancedAmount,
            regularPayment: $calculator->actualPaymentAmount,
            totalAmountFinancedExBrokerage: $calculator->input->financedAmountExBrokerage,
            totalAmountFinancedIncBrokerage: $calculator->input->totalFinancedAmount,
            schedule: $schedule->isNotEmpty() ? $schedule->map->toScheduledPayment() : $calculator->schedule,
            totalBalancePayable: $calculator->input->totalBalancePayable,
            repaymentExGst: $calculator->repaymentExGst,
            repaymentGstAmount: $calculator->repaymentGstAmount,
            repaymentTotalIncGst: $calculator->repaymentTotalIncGst,
            luxuryCarTax: $calculator->input->luxuryCarTax,
            nonClaimableGst: $calculator->input->nonClaimableGst,
            claimableGst: $calculator->input->claimableGst,
            gstAmount: $calculator->input->gstAmount,
            financedFees: $input->financedFees,
            upfrontFees: $input->upfrontFees,
        );
    }
}
