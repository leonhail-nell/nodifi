<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Controllers;

use App\Calculators\Actions\UpdateFinancialAnalysisAction;
use App\Calculators\Data\FinancialAnalysisData;
use App\Calculators\FinancialScorecards\Requests\ShowFinancialAnalysisRequest;
use App\Calculators\FinancialScorecards\Requests\UpdateFinancialAnalysisRequest;
use App\Models\Application as Models;

class FinancialAnalysisController
{
    public function show(
        ShowFinancialAnalysisRequest $request,
        Models\Application $application,
        Models\Calculator $calculator,
    ) {
        return FinancialAnalysisData::from($calculator->analysis);
    }

    public function update(
        UpdateFinancialAnalysisRequest $request,
        UpdateFinancialAnalysisAction $action,
        Models\Application $application,
        Models\Calculator $calculator,
    ) {
        return FinancialAnalysisData::from(
            $action($request, $calculator->analysis)
        );
    }
}
