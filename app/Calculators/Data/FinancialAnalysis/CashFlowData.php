<?php

declare(strict_types=1);

namespace App\Calculators\Data\FinancialAnalysis;

use App\Calculators\FinancialScorecards\Data\CashFlow;
use App\Calculators\FinancialScorecards\Data\FinancialAnalysisCashRatio;
use App\Calculators\FinancialScorecards\Data\FinancialAnalysisData;
use App\Data\Data;
use App\Models\Application\FinancialAnalysis;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CashFlowData extends Data
{
    /**
     * @param  \Illuminate\Support\Collection<\App\Calculators\FinancialScorecards\Enums\CashFlowChart>  $charts
     * @param  \Spatie\LaravelData\DataCollection<\App\Calculators\FinancialScorecards\Data\FinancialAnalysisCashRatio>  $data
     */
    public function __construct(
        public Collection $charts,
        public string $comments,
        #[DataCollectionOf(CashFlow::class)]
        public DataCollection $cashFlowData,
        #[DataCollectionOf(FinancialAnalysisCashRatio::class)]
        public DataCollection $cashRatioData,
    ) {}

    public static function fromFinancialAnalysis(
        FinancialAnalysis $analysis,
        FinancialAnalysisData $data,
    ): static {
        return new static(
            charts: $analysis->cash_flow_charts ?: collect(),
            comments: $analysis->cash_flow_comments ?: '',
            cashFlowData: CashFlow::collect($data->cashFlows->toCollection()->sortByDesc('year')->values(), DataCollection::class),
            cashRatioData: FinancialAnalysisCashRatio::collect($data->cashRatios->toCollection()->sortByDesc('year')->values(), DataCollection::class)
        );
    }
}
