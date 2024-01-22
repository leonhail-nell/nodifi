<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Calculators;

use App\Calculators\BasCalculator;
use App\Calculators\Data\Bas\BasCalculatorInput;
use App\Calculators\Data\Bas\BasCalculatorOutput;
use App\Calculators\Requests\BasCalculatorRequest;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculateBasController
{
    #[Operation('Calculate BAS')]
    #[Tag('Calculators')]
    #[Request(BasCalculatorRequest::class)]
    #[Response(BasCalculatorOutput::class)]
    public function __invoke(
        BasCalculatorRequest $request,
        BasCalculator $basCalculator,
    ) {
        return response($basCalculator(
            BasCalculatorInput::fromRequest($request)
        ));
    }
}
