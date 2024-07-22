<?php

declare(strict_types=1);

namespace App\Calculators\BusinessActivityStatements\Controllers;

use App\Calculators\BusinessActivityStatements\BusinessActivityStatement;
use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Calculators\BusinessActivityStatements\Data\BasCalculatorOutput;
use App\Calculators\BusinessActivityStatements\Requests\BasCalculatorRequest;
use App\Enums\ApiGroup;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculateBasController
{
    #[Operation('Calculate BAS')]
    #[Tag(ApiGroup::Tools->value)]
    #[Request(BasCalculatorRequest::class)]
    #[Response(BasCalculatorOutput::class)]
    public function __invoke(
        BasCalculatorRequest $request,
        BusinessActivityStatement $basCalculator,
    ) {
        return response($basCalculator(
            BasCalculatorInput::fromRequest($request)
        ));
    }
}
