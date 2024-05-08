<?php

declare(strict_types=1);

namespace App\Calculators\Actions;

use App\Calculators\FinancialScorecards\Requests\UpdateFinancialAnalysisRequest;
use App\Models\Application\FinancialAnalysis;

class UpdateFinancialAnalysisAction
{
    public function __invoke(
        UpdateFinancialAnalysisRequest $request,
        FinancialAnalysis $analysis,
    ): FinancialAnalysis {
        return tap($analysis, fn (FinancialAnalysis $analysis) => $analysis->update(
            $request->safeSnake()
        ));
    }
}
