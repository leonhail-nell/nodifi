<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Controllers;

use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\FinancialScorecard;
use App\Calculators\FinancialScorecards\Requests\FinancialScorecardRequest;
use App\Enums\ApiGroup;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculateFinancialScorecardController
{
    #[Operation('Calculate FinancialScorecard')]
    #[Tag(ApiGroup::Tools->value)]
    #[Request(FinancialScorecardRequest::class)]
    #[Response(Scorecard::class)]
    public function __invoke(
        FinancialScorecard $financialScorecard,
        FinancialScorecardRequest $request,
    ) {
        return response($financialScorecard($request));
    }
}
