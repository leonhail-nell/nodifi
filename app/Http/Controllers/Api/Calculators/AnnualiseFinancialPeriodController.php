<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Calculators;

use App\Calculators\FinancialScorecard\Data\Period;
use App\Calculators\FinancialScorecard\Requests\AnnualiseFinancialPeriodRequest;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class AnnualiseFinancialPeriodController
{
    #[Operation('Annualise FinancialScorecard Period')]
    #[Tag('Calculators')]
    #[Request(AnnualiseFinancialPeriodRequest::class)]
    #[Response(Period::class)]
    public function __invoke(
        AnnualiseFinancialPeriodRequest $request,
    ) {
        return response(Period::from($request)->annualise());
    }
}
