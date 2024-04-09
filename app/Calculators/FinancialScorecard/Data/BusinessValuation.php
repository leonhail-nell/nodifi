<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

class BusinessValuation extends Data
{
    public Money $adjustedEbitdao;

    public Money $indicativeValuation;

    public function __construct(
        private Period $period,
        public float $ebitdaoMultiplier,
        public string $businessValueComments,
    ) {
        $this->adjustedEbitdao = $this->adjustedEbitdao();
        $this->indicativeValuation = $this->indicativeValuation();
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
