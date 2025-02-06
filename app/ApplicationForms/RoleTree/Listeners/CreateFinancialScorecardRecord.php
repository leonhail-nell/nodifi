<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Listeners;

use App\ApplicationForms\RoleTree\Events\BusinessAddedToRoleTree;
use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Data\CalculatorData;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Enums\DataSource;
use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Models\Application\Application;
use App\Models\Application\Calculator;

class CreateFinancialScorecardRecord
{
    public function __construct(
        protected StoreCalculatorAction $createCalculator,
    ) {}

    public function handle(BusinessAddedToRoleTree $event): void
    {
        $this->findOrCreateScorecard($event)->analysis()->firstOrCreate();
    }

    private function findOrCreateScorecard(BusinessAddedToRoleTree $event): Calculator
    {
        if (! $scorecard = $event->business->calculators()
            ->forApplication($event->application)
            ->financialScorecards()
            ->first()
        ) {
            $scorecard = $event->business->calculators()->create([
                'application_id' => $event->application->id,
                'type' => CalculatorType::FinancialScorecard,
                'input' => Scorecard::blank()->forBusiness($event->business),
            ]);
        }

        $this->AddScorecardToConsolidatedGroup($scorecard, $event->application);

        return $scorecard;
    }

    private function AddScorecardToConsolidatedGroup(Calculator $calculator, Application $application)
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
                'aggregate_children' => array_merge($parent->aggregate_children, [$calculator->id]),
            ]);
        }

        ApplicationCalculatorWasUpdated::dispatch($parent);
    }
}
