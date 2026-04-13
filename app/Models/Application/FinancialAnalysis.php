<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Calculators\FinancialScorecards\Enums\CashFlowChart;
use App\Calculators\FinancialScorecards\Enums\FundingAndServicingChart;
use App\Calculators\FinancialScorecards\Enums\ProfitabilityChart;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\AsCollection;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialAnalysis extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    /**
     * @return BelongsTo<Calculator, $this>
     */
    public function calculator(): BelongsTo
    {
        return $this->belongsTo(Calculator::class);
    }

    public function hasProfitabilityChartEbitda(): bool
    {
        return $this->profitability_charts?->contains(ProfitabilityChart::Ebitda) ?: false;
    }

    public function hasProfitabilityChartReturnOnTotalEquity(): bool
    {
        return $this->profitability_charts?->contains(ProfitabilityChart::ReturnOnTotalEquity) ?: false;
    }

    public function hasProfitabilityChartNetProfitMarginPercentage(): bool
    {
        return $this->profitability_charts?->contains(ProfitabilityChart::NetProfitMarginPercentage) ?: false;
    }

    public function hasProfitabilityChartGrossProfitMarginPercentage(): bool
    {
        return $this->profitability_charts?->contains(ProfitabilityChart::GrossProfitMarginPercentage) ?: false;
    }

    public function hasProfitabilityChartRevenueGrowthPercentage(): bool
    {
        return $this->profitability_charts?->contains(ProfitabilityChart::RevenueGrowthPercentage) ?: false;
    }

    public function hasProfitabilityChartReturnOnTotalAssetsPercentage(): bool
    {
        return $this->profitability_charts?->contains(ProfitabilityChart::ReturnOnTotalAssetsPercentage) ?: false;
    }

    public function hasCashFlowChartPayablesDays(): bool
    {
        return $this->cash_flow_charts?->contains(CashFlowChart::PayablesDays) ?: false;
    }

    public function hasCashFlowChartInventoryDays(): bool
    {
        return $this->cash_flow_charts?->contains(CashFlowChart::InventoryDays) ?: false;
    }

    public function hasCashFlowChartReceivableDays(): bool
    {
        return $this->cash_flow_charts?->contains(CashFlowChart::ReceivableDays) ?: false;
    }

    public function hasCashFlowChartWorkingCapitalDays(): bool
    {
        return $this->cash_flow_charts?->contains(CashFlowChart::WorkingCapitalDays) ?: false;
    }

    public function hasFundingAndServicingChartDebtToAssets(): bool
    {
        return $this->funding_and_servicing_charts?->contains(FundingAndServicingChart::DebtToAssets) ?: false;
    }

    public function hasFundingAndServicingChartDebtToEquity(): bool
    {
        return $this->funding_and_servicing_charts?->contains(FundingAndServicingChart::DebtToEquity) ?: false;
    }

    public function hasFundingAndServicingChartDebtToEbitda(): bool
    {
        return $this->funding_and_servicing_charts?->contains(FundingAndServicingChart::DebtToEbitda) ?: false;
    }

    public function hasFundingAndServicingChartInterestCover(): bool
    {
        return $this->funding_and_servicing_charts?->contains(FundingAndServicingChart::InterestCover) ?: false;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'profitability_charts' => AsEnumCollection::class.':'.ProfitabilityChart::class,
            'cash_flow_charts' => AsEnumCollection::class.':'.CashFlowChart::class,
            'funding_and_servicing_charts' => AsEnumCollection::class.':'.FundingAndServicingChart::class,
            'earnings_multiple' => AsCollection::class,
        ];
    }
}
