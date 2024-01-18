<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Calculators;

use App\Calculators\BasCalculator;
use App\Calculators\Data\Bas\BasCalculatorInput;
use App\Calculators\Requests\BasCalculatorRequest;

class CalculateBasController
{
    public function __invoke(
        BasCalculatorRequest $request,
        BasCalculator $basCalculator,
    ) {
        return response($basCalculator(
            BasCalculatorInput::fromRequest($request)
        ));
    }
}
