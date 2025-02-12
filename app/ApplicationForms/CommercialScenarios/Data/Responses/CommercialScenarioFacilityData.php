<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses;

use App\Data\Data;
use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\Product;
use App\Enums\CommercialLending\RepaymentType;
use App\Models\Application\CommercialScenarioFacility;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class CommercialScenarioFacilityData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $key,
        public readonly FacilityType $type,
        public readonly string $useOfFunds,
        public readonly Money $additionalFunds,

        public readonly Money $existingAmountFinanced,
        public readonly Product $existingProduct,
        public readonly string $existingLender,
        public readonly int $existingTerm,
        public readonly RepaymentType $existingRepaymentType,
        public readonly float $existingInterestRate,
        public readonly float $existingInterestRateBuffer,
        public readonly string $existingLoanReference,
        public readonly bool $existingHasManualRepaymentsCalculation,
        public readonly Money $existingManualMonthlyRepayment,
        public readonly Money $existingManualAnnualRepayment,
        public readonly Money $existingManualBufferedRepayment,
        public readonly Money $existingManualBufferedAnnualRepayment,
        public readonly Money $existingMonthlyRepayment,
        public readonly Money $existingAnnualRepayment,
        public readonly Money $existingBufferedMonthlyRepayment,
        public readonly Money $existingBufferedAnnualRepayment,

        public readonly Money $proposedAmountFinanced,
        public readonly Product $proposedProduct,
        public readonly string $proposedLender,
        public readonly int $proposedTerm,
        public readonly RepaymentType $proposedRepaymentType,
        public readonly float $proposedInterestRate,
        public readonly float $proposedInterestRateBuffer,
        public readonly bool $proposedHasManualRepaymentsCalculation,
        public readonly Money $proposedManualMonthlyRepayment,
        public readonly Money $proposedManualAnnualRepayment,
        public readonly Money $proposedManualBufferedRepayment,
        public readonly Money $proposedManualBufferedAnnualRepayment,
        public readonly Money $proposedMonthlyRepayment,
        public readonly Money $proposedAnnualRepayment,
        public readonly Money $proposedBufferedMonthlyRepayment,
        public readonly Money $proposedBufferedAnnualRepayment,

        /** @var \App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioSecurityData[] */
        public readonly array $securities,
    ) {}

    public static function fromFacility(CommercialScenarioFacility $facility): static
    {
        return new self(
            id: $facility->id,
            key: $facility->key,
            type: $facility->type,
            useOfFunds: $facility->use_of_funds,
            additionalFunds: $facility->additional_funds,

            existingAmountFinanced: Money::make($facility->existing_amount_financed),
            existingProduct: $facility->existing_product ?: Product::Other,
            existingLender: $facility->existing_lender,
            existingTerm: $facility->existing_term,
            existingRepaymentType: $facility->existing_repayment_type,
            existingInterestRate: $facility->existing_interest_rate,
            existingInterestRateBuffer: $facility->existing_interest_rate_buffer,
            existingLoanReference: $facility->existing_loan_reference,
            existingHasManualRepaymentsCalculation: $facility->existing_has_manual_repayments_calculation,
            existingManualMonthlyRepayment: Money::make($facility->existing_manual_monthly_repayment),
            existingManualAnnualRepayment: Money::make($facility->existing_manual_annual_repayment),
            existingManualBufferedRepayment: Money::make($facility->existing_manual_buffered_monthly_repayment),
            existingManualBufferedAnnualRepayment: Money::make($facility->existing_manual_buffered_annual_repayment),
            existingMonthlyRepayment: $facility->existing_monthly_repayment,
            existingAnnualRepayment: $facility->existing_annual_repayment,
            existingBufferedMonthlyRepayment: $facility->existing_buffered_monthly_repayment,
            existingBufferedAnnualRepayment: $facility->existing_buffered_annual_repayment,

            proposedAmountFinanced: Money::make($facility->proposed_amount_financed),
            proposedProduct: $facility->proposed_product ?: Product::Other,
            proposedLender: $facility->proposed_lender,
            proposedTerm: $facility->proposed_term,
            proposedRepaymentType: $facility->proposed_repayment_type,
            proposedInterestRate: $facility->proposed_interest_rate,
            proposedInterestRateBuffer: $facility->proposed_interest_rate_buffer,
            proposedHasManualRepaymentsCalculation: $facility->proposed_has_manual_repayments_calculation,
            proposedManualMonthlyRepayment: Money::make($facility->proposed_manual_monthly_repayment),
            proposedManualAnnualRepayment: Money::make($facility->proposed_manual_annual_repayment),
            proposedManualBufferedRepayment: Money::make($facility->proposed_manual_buffered_monthly_repayment),
            proposedManualBufferedAnnualRepayment: Money::make($facility->proposed_manual_buffered_annual_repayment),
            proposedMonthlyRepayment: $facility->proposed_monthly_repayment,
            proposedAnnualRepayment: $facility->proposed_annual_repayment,
            proposedBufferedMonthlyRepayment: $facility->proposed_buffered_monthly_repayment,
            proposedBufferedAnnualRepayment: $facility->proposed_buffered_annual_repayment,

            securities: $facility
                ->commercialScenarioSecurities
                ->map(CommercialScenarioSecurityData::fromCommercialScenarioSecurity(...))
                ->all(),
        );
    }
}
