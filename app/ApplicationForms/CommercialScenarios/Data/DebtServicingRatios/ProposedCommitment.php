<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios;

use App\Data\Data;
use App\Models\Application\CommercialScenarioEntity;
use Illuminate\Support\Collection;

class ProposedCommitment extends Data
{
    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\CommittedRepayment>  $repayments
     */
    public function __construct(
        public string $name,
        public Collection $repayments,
    ) {}

    public static function fromCommercialScenarioEntity(CommercialScenarioEntity $commercialScenarioEntity): self
    {
        return new static(
            name: $commercialScenarioEntity->business?->name ?: "Business {$commercialScenarioEntity->business->id}",
            repayments: $commercialScenarioEntity
                ->commercialScenarioFacilities
                ->filter->hasProposedFinancials()
                ->map(CommittedRepayment::fromFacility(...))
                ->values(),
        );
    }
}
