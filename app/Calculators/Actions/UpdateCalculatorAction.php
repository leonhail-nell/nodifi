<?php

declare(strict_types=1);

namespace App\Calculators\Actions;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\Requests\UpdateCalculatorRequest;
use App\Models\Application\Calculator;

class UpdateCalculatorAction
{
    public function __invoke(
        UpdateCalculatorRequest $request,
        Calculator $calculator,
    ): Calculator {
        $calculator->fill([
            'input' => CalculatorInput::fromCalculatorInputRequest($request->input('input'), $calculator->type) ?: $calculator->input,
        ])
            ->person()->associate($request->input('person_id', $calculator->person_id))
            ->business()->associate($request->input('business_id', $calculator->business_id))
            ->save();

        return $calculator;
    }
}
