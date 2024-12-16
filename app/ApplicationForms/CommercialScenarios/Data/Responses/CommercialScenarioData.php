<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Data\Data;
use App\Enums\CommercialLending\DebtServicingMethod;
use App\Models\Application\CommercialScenario;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\PartTree\PartTree;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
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
        public bool $hasConsolidatedGroup,
        public bool $hasSummarisedFinancials,
        public Money $proposedLending,
        public DebtServicingMethod $debtServicingMethod,
        #[DataCollectionOf(BusinessData::class)]
        public DataCollection $debtServicingBusinesses,
        #[DataCollectionOf(CommercialScenarioEntityData::class)]
        public DataCollection $entities,
    ) {}

    public static function fromCommercialScenario(CommercialScenario $commercialScenario)
    {
        $entities = CommercialScenarioEntityData::collection($commercialScenario
            ->commercialScenarioEntities
            ->filter->isInPartTree()
            ->values()
        );

        $businesses = BusinessData::collection(
            $commercialScenario->businesses->filter->isInPartTree()
        );

        $partTree = PartTree::make($commercialScenario->application);

        return new static(
            id: $commercialScenario->id,
            name: $commercialScenario->name ?: 'Scenario',
            description: $commercialScenario->description ?: '',
            securityComments: $commercialScenario->security_comments,
            proposedCreditConditions: $commercialScenario->proposed_credit_conditions,
            proposedPricing: $commercialScenario->proposed_pricing,
            recommendations: $commercialScenario->recommendations,
            proposedLending: Money::make(0)->add(...$entities->toCollection()->map->proposedLending),
            debtServicingMethod: $commercialScenario->debt_servicing_method,
            debtServicingBusinesses: $businesses,
            entities: $entities,
            hasConsolidatedGroup: $partTree->hasConsolidatedGroup(),
            hasSummarisedFinancials: $partTree->hasSummarisedFinancials(),
        );
    }
}
