<?php

declare(strict_types=1);

namespace App\Calculators\WALE\Controllers;

use App\Calculators\WALE\Data\Input;
use App\Calculators\WALE\Requests\WaleCalculatorRequest;
use App\Calculators\WALE\WaleCalculator;
use App\Http\Controllers\Controller;

class CalculateWaleController extends Controller
{
    public function __invoke(
        WaleCalculator $waleCalculator,
        WaleCalculatorRequest $request,
    ) {
        return response($waleCalculator(
            Input::fromWaleCalculatorRequest($request)
        ));
    }
}
