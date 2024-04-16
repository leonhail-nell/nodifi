<?php

declare(strict_types=1);

namespace App\Calculators\Actions;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Requests\StoreCalculatorRequest;
use App\Models\Application\Application;
use App\Models\Application\Calculator;

class StoreCalculatorAction
{
    public function __invoke(
        StoreCalculatorRequest $request,
        Application $application,
    ): Calculator {
        return tap($application->calculators()->make([
            'type' => $type = $request->enum('type', CalculatorType::class),
            'input' => CalculatorInput::fromCalculatorInputRequest($request->input('input'), $type),
        ]), function (Calculator $calculator) use ($request) {
            $calculator->save();

            $calculator->people()->attach($request->input('people'));
            $calculator->businesses()->attach($request->input('businesses'));
        });
    }
}
