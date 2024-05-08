<?php

declare(strict_types=1);

namespace App\Calculators\Data;

use App\Calculators\Data\FinancialAnalysis\BusinessValueData;
use App\Calculators\Data\FinancialAnalysis\CashFlowData;
use App\Calculators\Data\FinancialAnalysis\FundingAndServicingData;
use App\Calculators\Data\FinancialAnalysis\ProfitabilityData;
use App\Calculators\FinancialScorecards\Data\FinancialAnalysisData as ScorecardAnalysisData;
use App\Data\Data;
use App\Models\Application\FinancialAnalysis;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FinancialAnalysisData extends Data
{
    public function __construct(
        public string $id,
        public ProfitabilityData $profitability,
        public CashFlowData $cashFlow,
        public FundingAndServicingData $fundingAndServicing,
        public BusinessValueData $businessValue,
        public string $industryAnalysis,
        public string $observations,
    ) {
    }

    public static function fromFinancialAnalysis(FinancialAnalysis $analysis): static
    {
        $financialAnalysisData = ScorecardAnalysisData::from($analysis->calculator->input);

        return new static(
            id: $analysis->id,
            profitability: ProfitabilityData::from($analysis, $financialAnalysisData),
            cashFlow: CashFlowData::from($analysis, $financialAnalysisData),
            fundingAndServicing: FundingAndServicingData::from($analysis),
            businessValue: BusinessValueData::from($analysis),
            industryAnalysis: $analysis->industry_analysis ?: '',
            observations: $analysis->observations ?: '',
        );
    }
}
