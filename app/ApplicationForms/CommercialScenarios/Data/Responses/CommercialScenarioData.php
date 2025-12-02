<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Data\Data;
use App\Enums\CommercialLending\DebtServicingMethod;
use App\Models\Application\Calculator;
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
        #[DataCollectionOf(CommercialScenarioSecurityData::class)]
        public DataCollection $securities,
        #[DataCollectionOf(SourcesOfAdditionalFundsData::class)]
        public DataCollection $sourcesOfAdditionalFunds,
        public Money $totalAdditionalFunds,
        public Money $totalAmountFinanced,
        public Money $totalExistingAmountFinanced,
        public Money $totalExistingMonthlyRepayment,
        public Money $totalProposedAmountFinanced,
        public Money $totalProposedMonthlyRepayment,
        public int $totalFacilityCount,
        public bool $isPrimary,
    ) {}

    public static function fromCommercialScenario(CommercialScenario $commercialScenario): static
    {
        $commercialScenario->load([
            'application',
            'businesses.calculators',
            'businesses.kind',
            'commercialScenarioSecurities.businesses',
            'commercialScenarioSecurities.people',
            'commercialScenarioEntities.commercialScenarioFacilities.commercialScenarioSecurities',
            'commercialScenarioEntities.business',
        ]);

        $partTree = PartTree::make($commercialScenario->application);

        $entities = CommercialScenarioEntityData::collection($commercialScenario
            ->commercialScenarioEntities
            ->filter(fn ($entity) => filled($entity->business) && $partTree->has($entity->business))
            ->values()
        );

        $sourcesOfAdditionalFunds = SourcesOfAdditionalFundsData::collection(
            $commercialScenario->sources_of_additional_funds->map(fn ($facility) => SourcesOfAdditionalFundsData::fromCommercialScenarioFacility($facility))
        );

        $businesses = BusinessData::collection($commercialScenario->businesses
            ->filter(fn ($business) => filled($business) && $partTree->has($business))
            ->values()
        );

        $securities = CommercialScenarioSecurityData::collection($commercialScenario->commercialScenarioSecurities);

        $hasSummarisedFinancials = $commercialScenario->application?->loan?->hasConsolidatedGroup() && $commercialScenario
            ->application
            ->calculators
            ->filter(fn (Calculator $calculator) => $calculator->isFinancialScorecard() && $calculator->isForApplication())
            ->isNotEmpty();

        return new static(
            id: $commercialScenario->id,
            name: $commercialScenario->name ?: 'Scenario',
            description: $commercialScenario->description ?: '',
            securityComments: $commercialScenario->security_comments,
            proposedCreditConditions: $commercialScenario->proposed_credit_conditions,
            proposedPricing: $commercialScenario->proposed_pricing,
            recommendations: $commercialScenario->recommendations,
            hasConsolidatedGroup: (bool) $commercialScenario->application?->loan?->hasConsolidatedGroup(),
            hasSummarisedFinancials: $hasSummarisedFinancials,
            proposedLending: Money::make(0)->add(...collect($entities->toCollection())
                ->map->proposedAmountFinanced
            ),
            debtServicingMethod: $commercialScenario->debt_servicing_method,
            debtServicingBusinesses: $businesses,
            entities: $entities,
            securities: $securities,
            sourcesOfAdditionalFunds: $sourcesOfAdditionalFunds,
            totalAdditionalFunds: $commercialScenario->total_additional_funds,
            totalAmountFinanced: $commercialScenario->total_amount_financed,
            totalExistingAmountFinanced: $commercialScenario->total_existing_amount_financed,
            totalExistingMonthlyRepayment: $commercialScenario->total_existing_monthly_repayment,
            totalProposedAmountFinanced: $commercialScenario->total_proposed_amount_financed,
            totalProposedMonthlyRepayment: $commercialScenario->total_proposed_monthly_repayment,
            totalFacilityCount: $commercialScenario->total_facility_count,
            isPrimary: $commercialScenario->is_primary ?? false,
        );
    }
}
