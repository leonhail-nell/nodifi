<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

class BusinessValuationData extends Data
{
    public Money $ebitdao;

    public Money $adjustedEbitdao;

    public Money $indicativeValuation;

    public Money $totalIncomeExpenseAdjustments;

    public function __construct(
        private Period $period,
        public string $year = '',
        public float $ebitdaoMultiplier = 1,
    ) {
        $this->year = $year ?: $period->year;
        $this->ebitdao = $period->ebitdao;
        $this->adjustedEbitdao = $this->adjustedEbitdao();
        $this->indicativeValuation = $this->indicativeValuation();
        $this->totalIncomeExpenseAdjustments = $period->totalIncomeExpenseAdjustments;
    }

    public static function fromPeriod(Period $period): static
    {
        return new static(period: $period);
    }

    private function adjustedEbitdao(): Money
    {
        return $this->period->ebitdao->add($this->period->totalIncomeExpenseAdjustments);
    }

    private function indicativeValuation(): Money
    {
        return $this->adjustedEbitdao()->toRational()->multipliedBy($this->ebitdaoMultiplier)->toMoney();
    }
}
