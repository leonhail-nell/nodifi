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
final class CommercialScenarioFacilityRowData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $key,
        public readonly FacilityType $type,
        public readonly bool $payout,
        public readonly Product $product,
        public readonly string $lender,
        public readonly Money $amountFinanced,
        public readonly float $rate,
        public readonly float $buffer,
        public readonly int $term,
        public readonly RepaymentType $repaymentType,
        public readonly Money $monthlyRepayment,
        public readonly Money $bufferedRepayment,
        /** @var \App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioSecurityData[] */
        public readonly array $securedBy = [],
    ) {}

    public static function existingFinancialsFromCommercialScenarioFacility(CommercialScenarioFacility $facility): self
    {
        return new self(
            id: $facility->id,
            key: $facility->key,
            type: $facility->type,
            payout: $facility->type == FacilityType::ExistingToBePaidOut,
            product: $facility->existing_product ?: Product::Other,
            lender: $facility->existing_lender,
            amountFinanced: $facility->existing_amount_financed ?: Money::make(0),
            rate: $facility->existing_interest_rate,
            buffer: $facility->existing_interest_rate_buffer,
            term: $facility->existing_term,
            repaymentType: $facility->existing_repayment_type,
            monthlyRepayment: $facility->existing_monthly_repayment,
            bufferedRepayment: $facility->existing_buffered_monthly_repayment,
            securedBy: $facility
                ->commercialScenarioSecurities
                ->map(CommercialScenarioSecurityData::fromCommercialScenarioSecurity(...))
                ->all(),
        );
    }

    public static function proposedFinancialsFromCommercialScenarioFacility(CommercialScenarioFacility $facility): self
    {
        return new self(
            id: $facility->id,
            key: $facility->key,
            type: $facility->type,
            payout: $facility->type == FacilityType::ExistingToBePaidOut,
            product: $facility->proposed_product ?: Product::Other,
            lender: $facility->proposed_lender,
            amountFinanced: $facility->proposed_amount_financed ?: Money::make(0),
            rate: $facility->proposed_interest_rate,
            buffer: $facility->proposed_interest_rate_buffer,
            term: $facility->proposed_term,
            repaymentType: $facility->proposed_repayment_type,
            monthlyRepayment: $facility->proposed_monthly_repayment,
            bufferedRepayment: $facility->proposed_buffered_monthly_repayment,
            securedBy: $facility
                ->commercialScenarioSecurities
                ->map(CommercialScenarioSecurityData::fromCommercialScenarioSecurity(...))
                ->all(),
        );
    }
}
