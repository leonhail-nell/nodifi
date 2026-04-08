<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Controllers;

use App\Calculators\Data\FinancialScorecardImportData;
use App\Calculators\FinancialScorecards\Actions\ApplyImportedFinancialsToScorecard;
use App\Calculators\FinancialScorecards\Requests\ApplyFinancialScorecardImportRequest;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use Symfony\Component\HttpFoundation\Response;

final readonly class ApplyFinancialScorecardImportController
{
    public function __invoke(
        ApplyFinancialScorecardImportRequest $request,
        Application $application,
        Calculator $calculator,
        ApplyImportedFinancialsToScorecard $applyImportedFinancialsToScorecard,
    ): Response {
        $applyImportedFinancialsToScorecard->__invoke(
            financialScorecard: $calculator,
            data: $request
                ->collect('mapping')
                ->map(FinancialScorecardImportData::fromApplyFinancialScorecardInputRequest(...))
        );

        return response()->noContent();
    }
}
