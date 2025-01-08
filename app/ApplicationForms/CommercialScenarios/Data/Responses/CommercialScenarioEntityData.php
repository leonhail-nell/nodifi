<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Data\CommercialScenarios\FacilityData;
use App\Data\CommercialScenarios\SecurityData;
use App\Data\Data;
use App\Models\Application\CommercialScenarioEntity;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CommercialScenarioEntityData extends Data
{
    public function __construct(
        public string $id,
        public BusinessData $business,
        public Money $existingLending,
        public Money $existingRepayment,
        public Money $proposedLending,
        public Money $proposedRepayment,
        #[DataCollectionOf(FacilityData::class)]
        public DataCollection $facilities,
        #[DataCollectionOf(SecurityData::class)]
        public DataCollection $securities,
    ) {}

    public static function fromCommercialScenarioEntity(CommercialScenarioEntity $commercialScenarioEntity): self
    {
        return new static(
            id: $commercialScenarioEntity->id,
            business: BusinessData::from($commercialScenarioEntity->business),
            existingLending: Money::make(0)->add(...$commercialScenarioEntity
                ->facilities
                ->toCollection()
                ->map(fn ($facility) => $facility->existingLoan ?: Money::make(0))
            ),
            existingRepayment: Money::make(0)->add(...$commercialScenarioEntity
                ->facilities
                ->toCollection()
                ->map(fn ($facility) => $facility->existingRepayment ?: Money::make(0))
            ),
            proposedLending: Money::make(0)->add(...$commercialScenarioEntity
                ->facilities
                ->toCollection()
                ->map(fn ($facility) => $facility->proposedLoan ?: Money::make(0))
            ),
            proposedRepayment: Money::make(0)->add(...$commercialScenarioEntity
                ->facilities
                ->toCollection()
                ->map(fn ($facility) => $facility->proposedRepayment ?: Money::make(0))
            ),
            facilities: $commercialScenarioEntity->facilities,
            securities: $commercialScenarioEntity->securities
        );
    }
}
