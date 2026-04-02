<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Controllers;

use App\Calculators\Data\FinancialAnalysis\BusinessValueData;
use App\Calculators\FinancialScorecards\Concerns\ValidatesConsecutiveYears;
use App\Calculators\FinancialScorecards\Data\BusinessValuationData;
use App\Calculators\FinancialScorecards\Data\Period;
use App\Calculators\FinancialScorecards\Requests\IndicativeValuationRequest;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use Illuminate\Http\Response;

class CalculateIndicativeValuation
{
    use ValidatesConsecutiveYears;

    public function __invoke(
        IndicativeValuationRequest $request,
        Application $application,
        Calculator $calculator,
    ) {
        $periods = $request->collect('periods');

        return response(
            content: new BusinessValueData(
                comments: '',
                data: $calculator->input->periods->filter(
                    fn (Period $period) => $periods->pluck('year')->contains($period->year)
                )->map(fn (Period $period) => new BusinessValuationData(
                    period: $period,
                    ebitdaMultiplier: (float) $periods->where('year', $period->year)->value('ebitdaMultiplier')
                ))->values(),
                canGenerateCommentary: self::hasMinimumConsecutiveYears($calculator->input->periods->toCollection(), requiredConsecutive: 2),
            ),
            status: Response::HTTP_OK
        );
    }
}
