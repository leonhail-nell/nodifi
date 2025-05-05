<?php

declare(strict_types=1);

namespace App\Calculators\LoanCalculators\Controllers;

use App\Calculators\Actions\DeleteCalculatorAction;
use App\Models\Application\Calculator;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class DeleteLoanCalculatorController
{
    public function __invoke(
        Request $request,
        Calculator $calculator,
        DeleteCalculatorAction $deleteCalculator,
    ): Response {
        Gate::forUser($request->user())
            ->authorize('delete-loan-calculator', $calculator);

        $deleteCalculator($calculator);

        return response()->noContent();
    }
}
