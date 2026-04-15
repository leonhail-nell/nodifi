<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Controllers;

use App\Calculators\Data\CalculatorInput;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\StructuredPayments\Actions\UpdateLoanFromLoanCalculator;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Requests\CalculateStructuredPaymentsRequest;
use App\Models;
use Illuminate\Http\Response;

class UpdateLoanFromLoanCalculatorController
{
    public function __invoke(
        CalculateStructuredPaymentsRequest $request,
        Models\Application\Application $application,
        UpdateLoanFromLoanCalculator $updateLoan,
    ) {
        if (is_null($application->loan)) {
            return response(status: Response::HTTP_NOT_FOUND);
        }

        /** @var AmortisationFormData */
        $data = CalculatorInput::fromCalculatorInputRequest(
            $request->all(),
            CalculatorType::AmortisationCalculator,
        );

        $updateLoan->__invoke($application->loan, $data);

        return response()->noContent();
    }
}
