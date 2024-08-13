<?php

declare(strict_types=1);

namespace App\Calculators\Actions;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Events\ApplicationCalculatorWasCreated;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Enums\Kind;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use Illuminate\Support\Collection;

class StoreCalculatorAction
{
    public function __invoke(
        CalculatorType $type,
        Application $application,
        ?array $input = null,
        Collection $aggregateChildren = new Collection(),
        Collection $parties = new Collection(),
    ): Calculator {
        if ($type === CalculatorType::AmortisationCalculator) {
            throw_if($application->calculators()->amortisationSchedule()->exists());
        }

        $calculator = $application->calculators()->make([
            'type' => $type,
            'input' => CalculatorInput::fromCalculatorInputRequest($input, $type),
            'aggregate_children' => $aggregateChildren->toArray(),
        ]);
        $calculator->save();

        $calculator->people()->attach(
            $parties->where('kind.id', Kind::Person->value)->pluck('id')
        );

        $calculator->businesses()->attach(
            $parties->where('kind.id', Kind::Business->value)->pluck('id')
        );

        if ($calculator->isFinancialScorecard()) {
            $calculator->analysis()->firstOrCreate();
            $calculator->update([
                'input' => $calculator->input ?: Scorecard::blank(),
            ]);
        }

        ApplicationCalculatorWasCreated::dispatch($calculator);

        return $calculator->fresh();
    }
}
