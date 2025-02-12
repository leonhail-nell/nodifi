<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Data\Data;
use App\Models\Application\CommercialScenarioEntity;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CommercialScenarioEntityData extends Data
{
    public function __construct(
        public string $id,
        public BusinessData $business,
        /** @var \App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioFacilityRowData[] */
        public array $existingFacilities,
        /** @var \App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioFacilityRowData[] */
        public array $proposedFacilities,
        public Money $existingAmountFinanced,
        public Money $existingMonthlyRepayment,
        public Money $existingBufferedMonthlyRepayment,
        public Money $proposedAmountFinanced,
        public Money $proposedMonthlyRepayment,
        public Money $proposedBufferedMonthlyRepayment,
        public int $totalFacilities,
    ) {}

    public static function fromCommercialScenarioEntity(CommercialScenarioEntity $commercialScenarioEntity): self
    {
        return new static(
            id: $commercialScenarioEntity->id,
            business: BusinessData::from($commercialScenarioEntity->business),
            existingFacilities: collect($commercialScenarioEntity->commercialScenarioFacilities)
                ->filter->hasExistingFinancials()
                ->map(CommercialScenarioFacilityRowData::existingFinancialsFromCommercialScenarioFacility(...))
                ->values()
                ->all(),
            proposedFacilities: collect($commercialScenarioEntity->commercialScenarioFacilities)
                ->filter->hasProposedFinancials()
                ->map(CommercialScenarioFacilityRowData::proposedFinancialsFromCommercialScenarioFacility(...))
                ->values()
                ->all(),
            existingAmountFinanced: $commercialScenarioEntity->existing_amount_financed,
            existingMonthlyRepayment: $commercialScenarioEntity->existing_monthly_repayment,
            existingBufferedMonthlyRepayment: $commercialScenarioEntity->existing_buffered_monthly_repayment,
            proposedAmountFinanced: $commercialScenarioEntity->proposed_amount_financed,
            proposedMonthlyRepayment: $commercialScenarioEntity->proposed_monthly_repayment,
            proposedBufferedMonthlyRepayment: $commercialScenarioEntity->proposed_buffered_monthly_repayment,
            totalFacilities: $commercialScenarioEntity->total_facilities,
        );
    }
}
