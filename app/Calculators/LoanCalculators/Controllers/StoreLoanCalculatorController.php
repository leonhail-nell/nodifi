<?php

declare(strict_types=1);

namespace App\Calculators\LoanCalculators\Controllers;

use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Data\CalculatorData;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\StructuredPayments\Requests\CalculateStructuredPaymentsRequest;

class StoreLoanCalculatorController
{
    public function __invoke(
        CalculateStructuredPaymentsRequest $request,
        StoreCalculatorAction $storeLoanCalculator,
    ): CalculatorData {
        return CalculatorData::from($storeLoanCalculator(
            type: CalculatorType::AmortisationCalculator,
            input: $request->validated(),
            user: $request->user(),
        ));
    }
}
