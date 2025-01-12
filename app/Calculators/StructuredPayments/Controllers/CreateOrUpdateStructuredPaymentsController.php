<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Controllers;

use App\Calculators\Actions\UpdateCalculatorAction;
use App\Calculators\Data\CalculatorData;
use App\Calculators\Requests\StoreCalculatorRequest;
use App\Calculators\StructuredPayments\Actions\EnsureStructuredCalculatorExists;
use App\Models;
use Illuminate\Http\Response;

class CreateOrUpdateStructuredPaymentsController
{
    public function __invoke(
        StoreCalculatorRequest $request,
        Models\Application\Application $application,
        EnsureStructuredCalculatorExists $ensureCalculatorExists,
        UpdateCalculatorAction $updateAction,
        ?Models\Application\Calculator $calculator = null,
    ): CalculatorData {
        $calculator ??= $ensureCalculatorExists->__invoke(
            application: $application,
            input: $request->input('input'),
        );

        abort_unless(
            $calculator->isAmortisationCalculator() ?: false,
            Response::HTTP_NOT_FOUND,
        );

        return CalculatorData::from($updateAction->__invoke(
            calculator: $calculator,
            input: $request->input('input'),
        ));
    }
}
