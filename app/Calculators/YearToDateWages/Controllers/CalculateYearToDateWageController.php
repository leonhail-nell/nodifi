<?php

declare(strict_types=1);

namespace App\Calculators\YearToDateWages\Controllers;

use App\Calculators\YearToDateWages\Data\YTDWageCalculatorOutput;
use App\Calculators\YearToDateWages\Requests\YTDWageCalculatorRequest;
use App\Calculators\YearToDateWages\Responses\YTDWageCalculatorResponse;
use App\Enums\ApiGroup;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculateYearToDateWageController
{
    #[Operation('Calculate Year-to-date Wage')]
    #[Tag(ApiGroup::Tools->value)]
    #[Request(YTDWageCalculatorRequest::class)]
    #[Response([
        'data' => YTDWageCalculatorOutput::class,
    ])]
    public function __invoke(YTDWageCalculatorRequest $request): YTDWageCalculatorResponse
    {
        return new YTDWageCalculatorResponse($request);
    }
}
