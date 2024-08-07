<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Controllers;

use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Actions\UpdateCalculatorAction;
use App\Calculators\Data\CalculatorData;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\Requests\StoreCalculatorRequest;
use App\Enums\ApiGroup;
use App\Models;
use App\OpenApi\Attributes;
use Illuminate\Http\Response;

class CreateOrUpdateStructuredPaymentsController
{
    #[Attributes\Operation('Create Or Update Structured Payment Calculator')]
    #[Attributes\Tag(ApiGroup::ApplicationFormsCalculations->value)]
    #[Attributes\Response(CalculatorData::class)]
    #[Attributes\Request(StoreCalculatorRequest::class)]
    public function __invoke(
        StoreCalculatorRequest $request,
        Models\Application\Application $application,
        StoreCalculatorAction $storeAction,
        UpdateCalculatorAction $updateAction,
    ): Response|CalculatorData {
        if ($calculator = $application->calculators()->amortisationSchedule()->first()) {
            return CalculatorData::from($updateAction->__invoke(
                calculator: $calculator,
                input: $request->input('input'),
            ));
        }

        return response(
            CalculatorData::from($storeAction->__invoke(
                type: $request->enum('type', CalculatorType::class),
                input: $request->input('input'),
                application: $application
            )),
            Response::HTTP_CREATED
        );
    }
}
