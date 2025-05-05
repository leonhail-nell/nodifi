<?php

declare(strict_types=1);

namespace App\Calculators\LoanCalculators\Controllers;

use App\Calculators\Actions\UpdateCalculatorAction;
use App\Calculators\Data\CalculatorData;
use App\Calculators\StructuredPayments\Requests\CalculateStructuredPaymentsRequest;
use App\Models\Application\Calculator;
use Illuminate\Support\Facades\Gate;

class UpdateLoanCalculatorController
{
    public function __invoke(
        CalculateStructuredPaymentsRequest $request,
        Calculator $calculator,
        UpdateCalculatorAction $updateCalculator,
    ): CalculatorData {
        Gate::forUser($request->user())
            ->authorize('update-loan-calculator', $calculator);

        return CalculatorData::from($updateCalculator(
            calculator: $calculator,
            input: $request->validated(),
        ));
    }
}
