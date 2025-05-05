<?php

declare(strict_types=1);

namespace App\Calculators\Actions;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Enums\DataSource;
use App\Calculators\Events\ApplicationCalculatorWasCreated;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Enums\Kind;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\User;
use Illuminate\Support\Collection;

class StoreCalculatorAction
{
    public function __invoke(
        CalculatorType $type,
        ?Application $application = null,
        ?array $input = null,
        ?DataSource $dataSource = null,
        Collection $aggregateChildren = new Collection(),
        Collection $parties = new Collection(),
        ?User $user = null,
    ): Calculator {
        $calculator = Calculator::make([
            'application_id' => $application?->id,
            'user_id' => $user?->id,
            'type' => $type,
            'input' => CalculatorInput::fromCalculatorInputRequest($input, $type),
            'data_source' => $dataSource,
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
