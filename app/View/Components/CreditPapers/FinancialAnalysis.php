<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Calculators\Data\FinancialAnalysisData;
use App\Data\CreditPapers\ConsolidatedGroupData;
use App\Models\Application;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FinancialAnalysis extends Component
{
    public function __construct(
        private readonly Application\FinancialAnalysis $financialAnalysis,
        private readonly ConsolidatedGroupData $consolidatedGroup,
    ) {}

    public function render(): View|Closure|string
    {
        $data = FinancialAnalysisData::from($this->financialAnalysis);
        $profitabilities = $data->profitability->data->toCollection()->sortByDesc('year');

        return view('components.credit-papers.financial-analysis', [
            'showFinancialAnalysis' => $this->showFinancialAnalysis(),
            'scorecard' => $this->financialAnalysis->calculator,
            'shouldShowIndustryAnalysis' => $this->consolidatedGroup->industryAnalysis,
            'shouldShowObservations' => $this->consolidatedGroup->observations,
            'analysis' => $this->financialAnalysis,
            'data' => $data,
            'shouldShowProfitability' => $this->consolidatedGroup->profitability,
            'profitabilities' => $profitabilities,
            'filteredYears' => collect($profitabilities->filter(fn ($p) => $p->revenueGrowth))->map->year,
            'cashRatios' => $data->cashFlow->cashRatioData->toCollection()->sortByDesc('year'),
            'shouldShowCashFlow' => $this->consolidatedGroup->cashFlow,
            'cashFlows' => $data->cashFlow->cashFlowData->toCollection()->sortByDesc('year'),
            'shouldShowFundingAndDebtServicing' => $this->consolidatedGroup->fundingAndDebtServicing,
            'servicingRatios' => $data->fundingAndServicing->data->toCollection()->sortByDesc('year'),
            'shouldShowBusinessValue' => $this->consolidatedGroup->businessValue,
            'businessValues' => $data->businessValue->data->toCollection()->sortByDesc('year'),
            'periods' => $this->financialAnalysis->calculator?->input->periods->toCollection()->sortByDesc('year'),
            'chartKey' => uniqid(),
        ]);
    }

    protected function showFinancialAnalysis(): bool
    {
        return $this->consolidatedGroup->industryAnalysis
            || $this->consolidatedGroup->observations
            || $this->consolidatedGroup->profitability
            || $this->consolidatedGroup->cashFlow
            || $this->consolidatedGroup->fundingAndDebtServicing
            || $this->consolidatedGroup->businessValue;
    }
}
