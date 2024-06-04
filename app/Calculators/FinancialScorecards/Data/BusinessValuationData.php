<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

class BusinessValuationData extends Data
{
    public readonly Money $ebitdao;

    public readonly Money $indicativeValuation;

    public readonly bool $isAnnualised;

    public function __construct(
        private Period $period,
        public string $year = '',
        public float $ebitdaoMultiplier = 1,
    ) {
        $this->year = $year ?: $period->year;
        $this->ebitdao = $period->ebitdao;
        $this->indicativeValuation = $this->indicativeValuation();
        $this->isAnnualised = $period->isAnnualised();
    }

    public static function fromPeriod(Period $period): static
    {
        return new static(period: $period);
    }

    private function indicativeValuation(): Money
    {
        return $this->ebitdao->toRational()->multipliedBy($this->ebitdaoMultiplier)->toMoney();
    }
}
