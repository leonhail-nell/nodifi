<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Controllers;

use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Data\Output;
use App\Calculators\StructuredPayments\Requests\CalculateStructuredPaymentsRequest;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculateStructuredPaymentsController extends Controller
{
    #[Operation('Get Structured Payments Calculation')]
    #[Tag(ApiGroup::Tools->value)]
    #[Request(CalculateStructuredPaymentsRequest::class)]
    #[Response(Output::class)]
    public function __invoke(
        CalculateStructuredPaymentsRequest $request,
        CalculateStructuredPayments $calculateStructuredPayments,
    ) {
        return response($calculateStructuredPayments(
            Input::fromCalculateStructuredPaymentsRequest($request)
        ));
    }
}
