<?php

declare(strict_types=1);

namespace App\Calculators\LoanCalculators\Controllers;

use App\Calculators\Data\CalculatorData;
use App\Models\Application\Calculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class GetLoanCalculatorController
{
    public function __invoke(
        Request $request,
        Calculator $calculator,
    ): CalculatorData {
        Gate::forUser($request->user())
            ->authorize('view-loan-calculator', $calculator);

        return CalculatorData::from($calculator);
    }
}
