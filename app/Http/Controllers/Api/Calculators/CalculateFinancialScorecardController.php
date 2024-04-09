<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Calculators;

use App\Calculators\FinancialScorecard\Data\Scorecard;
use App\Calculators\FinancialScorecard\FinancialScorecard;
use App\Calculators\FinancialScorecard\Requests\FinancialScorecardRequest;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculateFinancialScorecardController
{
    #[Operation('Calculate FinancialScorecard')]
    #[Tag('Calculators')]
    #[Request(FinancialScorecardRequest::class)]
    #[Response(Scorecard::class)]
    public function __invoke(
        FinancialScorecard $financialScorecard,
        FinancialScorecardRequest $request,
    ) {
        return response($financialScorecard($request));
    }
}
