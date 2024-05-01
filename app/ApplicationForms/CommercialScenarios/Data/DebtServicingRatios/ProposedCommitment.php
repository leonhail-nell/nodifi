<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios;

use App\Data\CommercialScenarios\FacilityData;
use App\Data\Data;
use App\Models\Application\CommercialScenarioEntity;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class ProposedCommitment extends Data
{
    public function __construct(
        public string $name,
        #[DataCollectionOf(FacilityData::class)]
        public DataCollection $facilities,
    ) {
    }

    public static function fromCommercialScenarioEntity(CommercialScenarioEntity $commercialScenarioEntity): self
    {
        return new static(
            name: $commercialScenarioEntity->business?->name ?: "Business {$commercialScenarioEntity->business->id}",
            facilities: $commercialScenarioEntity->facilities
        );
    }
}
