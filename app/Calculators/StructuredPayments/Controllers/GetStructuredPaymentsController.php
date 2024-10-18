<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Controllers;

use App\Calculators\Data\CalculatorData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;

class GetStructuredPaymentsController
{
    #[Attributes\Operation('Get Application Amortisation Schedule')]
    #[Attributes\Tag(ApiGroup::ApplicationFormsCalculations->value)]
    #[Attributes\Response(CalculatorData::class)]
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
