<?php

declare(strict_types=1);

namespace App\Calculators\WALE\Controllers;

use App\Calculators\WALE\Data\Input;
use App\Calculators\WALE\Data\Output;
use App\Calculators\WALE\Requests\WaleCalculatorRequest;
use App\Calculators\WALE\WaleCalculator;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculateWaleController extends Controller
{
    #[Operation('Get Weighted Average Lease Expiry')]
    #[Tag(ApiGroup::Tools->value)]
    #[Request(WaleCalculatorRequest::class)]
    #[Response(Output::class)]
    public function __invoke(
        WaleCalculator $waleCalculator,
        WaleCalculatorRequest $request,
    ) {
        return response($waleCalculator(
            Input::fromWaleCalculatorRequest($request)
        ));
    }
}
