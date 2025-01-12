<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Controllers;

use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Requests\CalculateStructuredPaymentsRequest;
use App\Http\Controllers\Controller;

class CalculateStructuredPaymentsController extends Controller
{
    public function __invoke(
        CalculateStructuredPaymentsRequest $request,
        CalculateStructuredPayments $calculateStructuredPayments,
    ) {
        return response($calculateStructuredPayments(
            Input::fromCalculateStructuredPaymentsRequest($request)
        ));
    }
}
