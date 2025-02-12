<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\CommercialScenarios\Requests\Facilities\CreateOrUpdateScenarioFacilityRequest;
use App\Data\Data;
use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\Product;
use App\Enums\CommercialLending\RepaymentType;
use App\Nodifi\Money\Money;

final class UpdateCommercialScenarioFacilityData extends Data
{
    public function __construct(
        public readonly FacilityType $type,
        public readonly string $key,
        public readonly string $use_of_funds,

        public readonly string $proposed_lender,
        public readonly Product $proposed_product,
        public readonly Money $proposed_amount_financed,
        public readonly int $proposed_term,
        public readonly RepaymentType $proposed_repayment_type,
        public readonly float $proposed_interest_rate,
        public readonly float $proposed_interest_rate_buffer,
        public readonly bool $proposed_has_manual_repayments_calculation,
        public readonly Money $proposed_manual_monthly_repayment,
        public readonly Money $proposed_manual_annual_repayment,
        public readonly Money $proposed_manual_buffered_monthly_repayment,
        public readonly Money $proposed_manual_buffered_annual_repayment,

        public readonly string $existing_lender,
        public readonly Product $existing_product,
        public readonly Money $existing_amount_financed,
        public readonly int $existing_term,
        public readonly RepaymentType $existing_repayment_type,
        public readonly float $existing_interest_rate,
        public readonly float $existing_interest_rate_buffer,
        public readonly string $existing_loan_reference,
        public readonly bool $existing_has_manual_repayments_calculation,
        public readonly Money $existing_manual_monthly_repayment,
        public readonly Money $existing_manual_annual_repayment,
        public readonly Money $existing_manual_buffered_monthly_repayment,
        public readonly Money $existing_manual_buffered_annual_repayment,
    ) {}

    public static function fromCreateOrUpdateScenarioFacilityRequest(CreateOrUpdateScenarioFacilityRequest $request): self
    {
        return new self(
            type: FacilityType::from($request->validated('type', FacilityType::class)),
            use_of_funds: $request->input('useOfFunds') ?: '',
            key: '',

            proposed_lender: $request->validated('proposed.lender') ?: '',
            proposed_product: Product::tryFromNull($request->validated('proposed.product')) ?: Product::Other,
            proposed_amount_financed: Money::make($request->validated('proposed.amountFinanced')),
            proposed_term: $request->validated('proposed.term') ?: 0,
            proposed_repayment_type: RepaymentType::tryFromNull($request->validated('proposed.repaymentType')) ?: RepaymentType::InterestOnly,
            proposed_interest_rate: (float) $request->validated('proposed.interestRate') ?: 0,
            proposed_interest_rate_buffer: (float) $request->validated('proposed.interestRateBuffer') ?: 0,
            proposed_has_manual_repayments_calculation: $request->validated('proposed.hasManualRepaymentsCalculation') ?: false,
            proposed_manual_monthly_repayment: Money::make($request->validated('proposed.manualMonthlyRepayment')),
            proposed_manual_annual_repayment: Money::make($request->validated('proposed.manualAnnualRepayment')),
            proposed_manual_buffered_monthly_repayment: Money::make($request->validated('proposed.manualBufferedMonthlyRepayment')),
            proposed_manual_buffered_annual_repayment: Money::make($request->validated('proposed.manualBufferedAnnualRepayment')),

            existing_lender: $request->validated('existing.lender') ?: '',
            existing_product: Product::tryFromNull($request->validated('existing.product')) ?: Product::Other,
            existing_amount_financed: Money::make($request->validated('existing.amountFinanced')),
            existing_term: $request->validated('existing.term') ?: 0,
            existing_repayment_type: RepaymentType::tryFromNull($request->validated('existing.repaymentType')) ?: RepaymentType::InterestOnly,
            existing_interest_rate: (float) $request->validated('existing.interestRate') ?: 0,
            existing_interest_rate_buffer: (float) $request->validated('existing.interestRateBuffer') ?: 0,
            existing_loan_reference: $request->validated('existing.loanReference') ?: '',
            existing_has_manual_repayments_calculation: $request->validated('existing.hasManualRepaymentsCalculation') ?: false,
            existing_manual_monthly_repayment: Money::make($request->validated('existing.manualMonthlyRepayment')),
            existing_manual_annual_repayment: Money::make($request->validated('existing.manualAnnualRepayment')),
            existing_manual_buffered_monthly_repayment: Money::make($request->validated('existing.manualBufferedMonthlyRepayment')),
            existing_manual_buffered_annual_repayment: Money::make($request->validated('existing.manualBufferedAnnualRepayment')),
        );
    }
}
