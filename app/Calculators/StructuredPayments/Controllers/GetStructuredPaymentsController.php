<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Controllers;

use App\Calculators\Data\CalculatorData;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use Illuminate\Http\Response;

class GetStructuredPaymentsController
{
    public function __invoke(
        Application $application,
        ?Calculator $calculator = null,
    ) {
        $calculator ??= $application->calculators()->amortisationSchedule()->forLoan()->first();

        abort_unless(
            $calculator?->isAmortisationCalculator() ?: false,
            Response::HTTP_NOT_FOUND,
        );

        return CalculatorData::fromModel($calculator);
    }
}
