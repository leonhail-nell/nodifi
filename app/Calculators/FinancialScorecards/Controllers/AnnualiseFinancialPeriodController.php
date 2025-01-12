<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Controllers;

use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Requests\AnnualiseFinancialPeriodRequest;

class AnnualiseFinancialPeriodController
{
    public function __invoke(
        AnnualiseFinancialPeriodRequest $request,
    ) {
        return response(Period::from($request)->annualise());
    }
}
