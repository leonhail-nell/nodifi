<?php

declare(strict_types=1);

namespace App\Calculators\Data\FinancialAnalysis;

use App\Calculators\FinancialScorecard\Data\CashFlow;
use App\Calculators\FinancialScorecard\Data\FinancialAnalysisCashRatio;
use App\Calculators\FinancialScorecard\Data\FinancialAnalysisData;
use App\Data\Data;
use App\Models\Application\FinancialAnalysis;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class CashFlowData extends Data
{
    /**
     * @param  \Illuminate\Support\Collection<\App\Calculators\Enum\FinancialAnalysis\CashFlowChart>  $charts
     * @param  \Spatie\LaravelData\Attributes\DataCollectionOf<\App\Calculators\FinancialScorecard\Data\CashFlow>  $data
     */
    public function __construct(
        public Collection $charts,
        public string $comments,
        #[DataCollectionOf(CashFlow::class)]
        public DataCollection $cashFlowData,
        #[DataCollectionOf(FinancialAnalysisCashRatio::class)]
        public DataCollection $cashRatioData,
    ) {
    }

    public static function fromFinancialAnalysis(
        FinancialAnalysis $analysis,
        FinancialAnalysisData $data,
    ): static {
        return new static(
            charts: $analysis->cash_flow_charts ?: collect(),
            comments: $analysis->cash_flow_comments ?: '',
            cashFlowData: $data->cashFlows,
            cashRatioData: $data->cashRatios
        );
    }
}
