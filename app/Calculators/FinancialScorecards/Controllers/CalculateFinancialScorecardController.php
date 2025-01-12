<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Controllers;

use App\Calculators\FinancialScorecards\FinancialScorecard;
use App\Calculators\FinancialScorecards\Requests\FinancialScorecardRequest;

class CalculateFinancialScorecardController
{
    public function __invoke(
        FinancialScorecard $financialScorecard,
        FinancialScorecardRequest $request,
    ) {
        return response($financialScorecard($request));
    }
}
