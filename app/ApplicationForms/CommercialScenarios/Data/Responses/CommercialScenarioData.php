<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses;

use App\Data\Data;
use App\Models\Application\CommercialScenario;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class CommercialScenarioData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $description,
        public string $securityComments,
        public string $proposedCreditConditions,
        public string $proposedPricing,
        public string $recommendations,
        public Money $proposedLending,
        #[DataCollectionOf(CommercialScenarioEntityData::class)]
        public DataCollection $entities,
    ) {
    }

    public static function fromCommercialScenario(CommercialScenario $commercialScenario)
    {
        $entities = CommercialScenarioEntityData::collection($commercialScenario
            ->commercialScenarioEntities
            ->filter->isInPartTree()
        );

        return new static(
            id: $commercialScenario->id,
            name: $commercialScenario->name ?: '',
            description: $commercialScenario->description ?: '',
            securityComments: $commercialScenario->security_comments,
            proposedCreditConditions: $commercialScenario->proposed_credit_conditions,
            proposedPricing: $commercialScenario->proposed_pricing,
            recommendations: $commercialScenario->recommendations,
            proposedLending: Money::make(0)->add(...$entities->toCollection()->map->proposedLending),
            entities: $entities
        );
    }
}
