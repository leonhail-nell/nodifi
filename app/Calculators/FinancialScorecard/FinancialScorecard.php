<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard;

use App\Calculators\FinancialScorecard\Data\Scorecard;
use App\Calculators\FinancialScorecard\Requests\FinancialScorecardRequest;

class FinancialScorecard
{
    public function __invoke(FinancialScorecardRequest $request): Scorecard
    {
        return Scorecard::fromRequest($request);
    }
}
