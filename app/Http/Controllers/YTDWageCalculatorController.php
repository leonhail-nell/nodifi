<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Calculators\Requests\YTDWageCalculatorRequest;
use App\Calculators\Responses\YTDWageCalculatorResponse;

class YTDWageCalculatorController extends Controller
{
    public function __invoke(YTDWageCalculatorRequest $request): YTDWageCalculatorResponse
    {
        return new YTDWageCalculatorResponse($request);
    }
}
