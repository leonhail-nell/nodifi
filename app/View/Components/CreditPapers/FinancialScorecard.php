<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\Calculators\FinancialScorecards\Data\CollectedIncomeExpenseAdjustmentPeriod;
use App\Calculators\FinancialScorecards\Data\Scorecard;
use App\Nodifi\Money\Money;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class FinancialScorecard extends Component
{
    public function __construct(
        private Scorecard $scorecard,
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.credit-papers.financial-scorecard', [
            'periods' => $this->scorecard->periods->toCollection()->sortByDesc('year'),
            'incomeExpenseAdjustments' => $this->incomeExpenseAdjustmentByYearAndDescription(),
        ]);
    }

    public function incomeExpenseAdjustmentByYearAndDescription(): Collection
    {
        $years = collect($this->scorecard->periods)->pluck('year')->sortDesc();

        return collect($this->scorecard->collectedIncomeExpenseAdjustments->toCollection())->mapWithKeys(fn ($item) => [
            $item->description => $years->map(fn ($year) => new CollectedIncomeExpenseAdjustmentPeriod(
                year: $year,
                amount: Money::make($item->periods->toCollection()->firstWhere('year', $year)?->amount ?? 0)
            )),
        ]);
    }
}
