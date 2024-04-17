<?php

declare(strict_types=1);

namespace App\Calculators\Data;

use App\Data\Data;
use App\Models\Application\FinancialAnalysis;
use Illuminate\Support\Collection;

class FinancialAnalysisData extends Data
{
    /**
     * @param  \Illuminate\Support\Collection<\App\Calculators\Enum\FinancialAnalysis\ProfitabilityChart>  $profitabilityCharts
     * @param  \Illuminate\Support\Collection<\App\Calculators\Enum\FinancialAnalysis\CashFlowChart>  $cashFlowCharts
     * @param  \Illuminate\Support\Collection<\App\Calculators\Enum\FinancialAnalysis\FundingAndServicingChart>  $fundingAndServicingCharts
     */
    public function __construct(
        public string $id,
        public Collection $profitabilityCharts,
        public string $profitabilityComments,
        public Collection $cashFlowCharts,
        public string $cashFlowComments,
        public Collection $fundingAndServicingCharts,
        public string $fundingAndServicingComments,
        public string $businessValue,
        public string $industryAnalysis,
        public string $observations,
    ) {
    }

    public static function fromFinancialAnalysis(FinancialAnalysis $analysis): static
    {
        return new static(
            id: $analysis->id,
            profitabilityCharts: $analysis->profitability_charts ?: collect(),
            profitabilityComments: $analysis->profitability_comments ?: '',
            cashFlowCharts: $analysis->cash_flow_charts ?: collect(),
            cashFlowComments: $analysis->cash_flow_comments ?: '',
            fundingAndServicingCharts: $analysis->funding_and_servicing_charts ?: collect(),
            fundingAndServicingComments: $analysis->funding_and_servicing_comments ?: '',
            businessValue: $analysis->business_value ?: '',
            industryAnalysis: $analysis->industry_analysis ?: '',
            observations: $analysis->observations ?: '',
        );
    }
}
