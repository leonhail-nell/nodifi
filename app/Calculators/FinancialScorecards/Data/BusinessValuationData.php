<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

class BusinessValuationData extends Data
{
    public readonly Money $ebitda;

    public readonly Money $indicativeValuation;

    public readonly bool $isAnnualised;

    public function __construct(
        private Period $period,
        public string $year = '',
        public float $ebitdaMultiplier = 1,
    ) {
        $this->year = $year ?: $period->year;
        $this->ebitda = $period->ebitda;
        $this->indicativeValuation = $this->indicativeValuation();
        $this->isAnnualised = $period->isAnnualised();
    }

    public static function fromPeriod(Period $period): static
    {
        return new static(period: $period);
    }

    private function indicativeValuation(): Money
    {
        return $this->ebitda->toRational()->multipliedBy($this->ebitdaMultiplier)->toMoney();
    }
}
