<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Calculators\Data\YTDWageCalculatorOutput;
use App\Calculators\Requests\YTDWageCalculatorRequest;
use App\Calculators\Responses\YTDWageCalculatorResponse;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class YTDWageCalculatorController extends Controller
{
    #[Operation('Calculate Year-to-date Wage')]
    #[Tag('Calculators')]
    #[Request(YTDWageCalculatorRequest::class)]
    #[Response([
        'data' => YTDWageCalculatorOutput::class,
    ])]
    public function __invoke(YTDWageCalculatorRequest $request): YTDWageCalculatorResponse
    {
        return new YTDWageCalculatorResponse($request);
    }
}
