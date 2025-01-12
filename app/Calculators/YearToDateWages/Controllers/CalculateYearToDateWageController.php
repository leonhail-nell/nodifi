<?php

declare(strict_types=1);

namespace App\Calculators\YearToDateWages\Controllers;

use App\Calculators\YearToDateWages\Requests\YTDWageCalculatorRequest;
use App\Calculators\YearToDateWages\Responses\YTDWageCalculatorResponse;

class CalculateYearToDateWageController
{
    public function __invoke(YTDWageCalculatorRequest $request): YTDWageCalculatorResponse
    {
        return new YTDWageCalculatorResponse($request);
    }
}
