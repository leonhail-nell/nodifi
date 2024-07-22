<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Controllers;

use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Requests\AnnualiseFinancialPeriodRequest;
use App\Enums\ApiGroup;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class AnnualiseFinancialPeriodController
{
    #[Operation('Annualise FinancialScorecard Period')]
    #[Tag(ApiGroup::Tools->value)]
    #[Request(AnnualiseFinancialPeriodRequest::class)]
    #[Response(Period::class)]
    public function __invoke(
        AnnualiseFinancialPeriodRequest $request,
    ) {
        return response(Period::from($request)->annualise());
    }
}
