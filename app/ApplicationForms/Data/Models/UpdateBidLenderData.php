<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Data\Output;
use App\Data\Data;
use App\Data\Quotes\ResultData;
use App\Models\Application\Lender;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Values\Frequency;
use Illuminate\Support\Facades\Log;
use Spatie\LaravelData\Optional;

final class UpdateBidLenderData extends Data
{
    public function __construct(
        public Optional|string|null $loan_term,
        public Optional|float|null $balloon_amount,
        public Optional|float|null $required_loan_amount,
        public Optional|float|null $total_loan_amount,
        public Optional|float|null $origination_fee,
        public Optional|float|null $establishment_fee,
        public Optional|float|null $risk_fee,
        public Optional|float|null $ppsr_fee,
        public Optional|float|null $monthly_account_fee,
        public Optional|string|null $payment_terms,
        public Optional|float|null $base_rate,
        public Optional|float|null $customer_rate,
        public Optional|float|null $brokerage_commission,
        public Optional|float|null $total_commission,
        public Optional|float|null $monthly_payment,
    ) {}

    public static function fromQuoteSetting(QuoteSetting $quoteSetting, Lender $lender): static
    {
        $result = ResultData::fromQuoteSetting($quoteSetting)
            ->first(fn (ResultData $result) => $result->lenderSlug === $lender->slug);

        if (is_null($result)) {
            Log::warning(sprintf('No quote results found for lender `%s`.', $lender->slug));
        }

        return self::defaultOptional([
            'loan_term' => $result?->termInMonths,
            'balloon_amount' => $result?->balloon->toFloat(),
            'required_loan_amount' => $result?->loanAmount->toFloat(),
            'total_loan_amount' => $result?->amountFinanced->toFloat(),
            'origination_fee' => $result?->originationFee->toFloat(),
            'establishment_fee' => $result?->bankSetupFee->toFloat(),
            'risk_fee' => 0.0,
            'ppsr_fee' => $result?->ppsrFee->toFloat(),
            'monthly_account_fee' => $result?->monthlyAccountFee->toFloat(),
            'payment_terms' => null,
            'base_rate' => (float) $result?->interestRate,
            'customer_rate' => (float) $result?->customerRate,
            'brokerage_commission' => $result?->commission->toFloat(),
            'total_commission' => $result?->totalCommission->toFloat(),
            'monthly_payment' => $result?->monthlyPayment->toFloat(),
        ]);
    }

    public static function fromAmortisationCalculator(AmortisationFormData $input, Output $output): static
    {
        return static::defaultOptional([
            'loan_term' => $input->loanTerm(),
            'balloon_amount' => $input->balloonAmount(),
            'required_loan_amount' => $input->loanAmount(),
            'total_loan_amount' => $output->totalAmountFinanced->toFloat(),
            'origination_fee' => $output->totalAmountFinancedIncBrokerage
                ->minus($output->totalAmountFinancedExBrokerage)
                ->toFloat(),
            'establishment_fee' => filled($input->upfrontFees) ? (float) $input->upfrontFees : null,
            'monthly_account_fee' => filled($input->monthlyFee) ? (float) $input->monthlyFee : null,
            'payment_terms' => $input->paymentTerms->value,
            'base_rate' => filled($input->wholesaleRate) ? (float) $input->wholesaleRate : null,
            'customer_rate' => $output->effectiveRate,
            'brokerage_commission' => $output->totalAmountFinancedIncBrokerage
                ->minus($output->totalAmountFinancedExBrokerage)
                ->toFloat(),
            'total_commission' => $output->totalAmountFinancedIncBrokerage
                ->minus($output->totalAmountFinancedExBrokerage)
                ->toFloat(),
            'monthly_payment' => $output->regularPayment
                ->normaliseFrequency(
                    current: $input->paymentFrequency->toFrequencyValue(),
                    new: Frequency::monthly(),
                )
                ->toFloat(),
        ]);
    }
}
