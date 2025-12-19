<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers\Data\ProposedFacilities;

use App\Enums\CommercialLending\FacilityType;
use App\Enums\CommercialLending\Product;
use App\Models\Application\CommercialScenarioFacility;
use Illuminate\Support\Collection;

final readonly class DetailedFacilityBreakdown
{
    private function __construct(
        public string $key,
        public string $businessName,
        public string $type,
        public string $existingLender,
        public string $existingProductType,
        public string $existingTerm,
        public string $existingRepaymentType,
        public string $existingLoanReference,
        public string $existingInterestRate,
        public string $existingBuffer,
        public string $existingAmountFinanced,
        public string $existingMonthlyRepayment,
        public string $existingRepaymentBuffer,
        public string $proposedLender,
        public string $proposedProductType,
        public string $proposedTerm,
        public string $proposedRepaymentType,
        public string $proposedInterestRate,
        public string $proposedBuffer,
        public string $proposedAmountFinanced,
        public string $proposedMonthlyRepayment,
        public string $proposedRepaymentBuffer,
        public Collection $securities,
    ) {}

    public static function fromFacility(CommercialScenarioFacility $facility): self
    {
        return new self(
            key: $facility->key,
            businessName: $facility->commercialScenarioEntity?->entity?->display_name ?: '-',
            type: $facility->type->toLabel(),
            existingLender: $facility->existing_lender ?: '-',
            existingProductType: $facility->existing_product && $facility->existing_product !== Product::Other ? $facility->existing_product->value : '-',
            existingTerm: $facility->existing_term ? $facility->existing_term.' Months' : '-',
            existingRepaymentType: $facility->type !== FacilityType::New ? $facility->existing_repayment_type->value : '-',
            existingLoanReference: $facility->existing_loan_reference ?: '-',
            existingInterestRate: $facility->existing_interest_rate ? $facility->existing_interest_rate.'%' : '-',
            existingBuffer: $facility->existing_interest_rate_buffer ? $facility->existing_interest_rate_buffer.'%' : '-',
            existingAmountFinanced: $facility->existing_amount_financed && ! $facility->existing_amount_financed->isZero() ? $facility->existing_amount_financed->toDollars() : '-',
            existingMonthlyRepayment: ! $facility->existing_monthly_repayment->isZero() ? $facility->existing_monthly_repayment->toDollars() : '-',
            existingRepaymentBuffer: ! $facility->existing_buffered_monthly_repayment->isZero() ? $facility->existing_buffered_monthly_repayment->toDollars() : '-',
            proposedLender: $facility->proposed_lender ?: '-',
            proposedProductType: self::mapProposedProductType($facility),
            proposedTerm: $facility->proposed_term ? $facility->proposed_term.' Months' : '-',
            proposedRepaymentType: $facility->type !== FacilityType::ExistingToBePaidOut ? $facility->proposed_repayment_type->value : '-',
            proposedInterestRate: $facility->proposed_interest_rate ? $facility->proposed_interest_rate.'%' : '-',
            proposedBuffer: $facility->proposed_interest_rate_buffer ? $facility->proposed_interest_rate_buffer.'%' : '-',
            proposedAmountFinanced: $facility->proposed_amount_financed && ! $facility->proposed_amount_financed->isZero() ? $facility->proposed_amount_financed->toDollars() : '-',
            proposedMonthlyRepayment: ! $facility->proposed_monthly_repayment->isZero() ? $facility->proposed_monthly_repayment->toDollars() : '-',
            proposedRepaymentBuffer: ! $facility->proposed_buffered_monthly_repayment->isZero() ? $facility->proposed_buffered_monthly_repayment->toDollars() : '-',
            securities: $facility->commercialScenarioSecurities->map(DetailedFacilityBreakdownSecurity::fromSecurity(...)),
        );
    }

    private static function mapProposedProductType(CommercialScenarioFacility $facility): string
    {
        return match ($facility->type) {
            FacilityType::ExistingToBePaidOut => 'Payout',
            default => $facility->proposed_product?->value ?: '-',
        };
    }
}
