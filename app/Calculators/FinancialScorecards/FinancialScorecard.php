<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards;

use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Calculators\FinancialScorecards\Requests\FinancialScorecardRequest;

class FinancialScorecard
{
    public function __invoke(FinancialScorecardRequest $request): Scorecard
    {
        return Scorecard::fromRequest($request);
    }
}
