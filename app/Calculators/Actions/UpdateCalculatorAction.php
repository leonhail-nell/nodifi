<?php

declare(strict_types=1);

namespace App\Calculators\Actions;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\Calculators\Requests\UpdateCalculatorRequest;
use App\Enums\Kind;
use App\Models\Application\Calculator;

class UpdateCalculatorAction
{
    public function __invoke(
        UpdateCalculatorRequest $request,
        Calculator $calculator,
    ): Calculator {
        $calculator->fill([
            'input' => CalculatorInput::fromCalculatorInputRequest($request->input('input'), $calculator->type) ?: $calculator->input,
            'aggregate_children' => $request->collect('aggregateChildren')->toArray(),
        ]);

        $calculator->people()->sync(
            $request->collect('parties')->where('kind_id', Kind::Person->value)->pluck('id')
        );

        $calculator->businesses()->sync(
            $request->collect('parties')->where('kind_id', Kind::Business->value)->pluck('id')
        );

        $calculator->save();

        ApplicationCalculatorWasUpdated::dispatch($calculator);

        return $calculator->refresh();
    }
}
