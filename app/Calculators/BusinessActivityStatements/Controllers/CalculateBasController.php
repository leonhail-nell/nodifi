<?php

declare(strict_types=1);

namespace App\Calculators\BusinessActivityStatements\Controllers;

use App\Calculators\BusinessActivityStatements\BusinessActivityStatement;
use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Calculators\BusinessActivityStatements\Requests\BasCalculatorRequest;

class CalculateBasController
{
    public function __invoke(
        BasCalculatorRequest $request,
        BusinessActivityStatement $basCalculator,
    ) {
        return response($basCalculator(
            BasCalculatorInput::fromRequest($request)
        ));
    }
}
