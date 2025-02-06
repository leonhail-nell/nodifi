<?php

declare(strict_types=1);

namespace App\Calculators\Actions;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\Enums\DataSource;
use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\Enums\Kind;
use App\Models\Application\Calculator;
use Illuminate\Support\Collection;

class UpdateCalculatorAction
{
    public function __invoke(
        Calculator $calculator,
        ?array $input = null,
        ?DataSource $dataSource = null,
        ?Collection $aggregateChildren = new Collection(),
        Collection $parties = new Collection(),
    ): Calculator {
        $calculator->fill([
            'input' => CalculatorInput::fromCalculatorInputRequest($input, $calculator->type) ?: $calculator->input,
            'data_source' => $dataSource,
            'aggregate_children' => $aggregateChildren?->toArray(),
        ]);

        $calculator->people()->sync(
            $parties->where('kind.id', Kind::Person->value)->pluck('id')
        );

        $calculator->businesses()->sync(
            $parties->where('kind.id', Kind::Business->value)->pluck('id')
        );

        $calculator->save();

        ApplicationCalculatorWasUpdated::dispatch($calculator);

        return $calculator->refresh();
    }
}
