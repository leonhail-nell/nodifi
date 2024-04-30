<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Calculators;

use App\Calculators\WALE\Data\Input;
use App\Calculators\WALE\Data\Output;
use App\Calculators\WALE\Requests\WaleCalculatorRequest;
use App\Calculators\WALE\WaleCalculator;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculateWaleController extends Controller
{
    #[Operation('Get Weighted Average Lease Expiry')]
    #[Tag('Calculators')]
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
