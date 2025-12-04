<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Actions;

use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Data\CalculatorData;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Enums\DataSource;
use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Person;

final readonly class CreateEntityScorecard
{
    public function __construct(
        protected StoreCalculatorAction $createCalculator,
    ) {}

    public function __invoke(Business|Person $entity): void
    {
        throw_if(
            is_null($application = $entity->application),
            'The entity must be associated with an application to create a scorecard.'
        );

        match (true) {
            $entity instanceof Business => $this->findOrCreateBusinessScorecard($application, $entity)->analysis()->firstOrCreate(),
            default => $this->findOrCreatePersonScorecard($application, $entity)->analysis()->firstOrCreate(),
        };
    }

    private function findOrCreateBusinessScorecard(Application $application, Business $business): Calculator
    {
        if (! $scorecard = $business->calculators()
            ->forApplication($application)
            ->financialScorecards()
            ->first()
        ) {
            $scorecard = $business->calculators()->create([
                'application_id' => $application->id,
                'type' => CalculatorType::FinancialScorecard,
                'input' => Scorecard::blank()->forBusiness($business),
            ]);
        }

        $this->addScorecardToConsolidatedGroup($scorecard, $application);

        return $scorecard;
    }

    private function findOrCreatePersonScorecard(Application $application, Person $person): Calculator
    {
        throw_if(
            ! $person->isApplicant() && $person->parentParts->filter->isSpecialPurposeVehicle()->isEmpty(),
            'Person scorecards can only be created for the root nodes on the application part tree structure.'
        );

        if (! $scorecard = $person->calculators()
            ->forApplication($application)
            ->financialScorecards()
            ->first()
        ) {
            $scorecard = $person->calculators()->create([
                'application_id' => $application->id,
                'type' => CalculatorType::FinancialScorecard,
                'input' => Scorecard::blank()->forPerson($person),
            ]);
        }

        $this->addScorecardToConsolidatedGroup($scorecard, $application);

        return $scorecard;
    }

    private function addScorecardToConsolidatedGroup(Calculator $calculator, Application $application)
    {
        if (! $parent = $application->calculators()
            ->financialScorecards()
            ->first()
            ?->parent()
        ) {
            $this->createCalculator->__invoke(
                type: CalculatorType::FinancialScorecard,
                input: Scorecard::blank()->toArray(),
                dataSource: DataSource::All,
                aggregateChildren: collect([$calculator->id]),
                parties: collect([]),
                application: $application
            );

            return;
        }

        if (! empty($parent->aggregate_children) && ! in_array($calculator->id, $parent->aggregate_children) && CalculatorData::fromModel($parent)->dataSource === DataSource::All) {
            $parent->update([
                'aggregate_children' => collect($parent->aggregate_children)
                    ->push($calculator->id)
                    ->all(),
            ]);
        }

        ApplicationCalculatorWasUpdated::dispatch($parent);
    }
}
