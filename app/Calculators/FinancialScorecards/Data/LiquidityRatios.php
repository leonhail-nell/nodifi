<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;

class LiquidityRatios extends Data
{
    public ?float $cashRatio;

    public ?float $currentRatio;

    public ?float $quickRatio;

    public function __construct(
        public Period $period,
    ) {
        $this->cashRatio = $this->cashRatio();
        $this->currentRatio = $this->currentRatio();
        $this->quickRatio = $this->quickRatio();
    }

    private function cashRatio(): float
    {
        if ($this->period->balanceSheet->totalCurrentLiabilities->isZero()) {
            return 0;
        }

        return $this->period->balanceSheet->cash->toRational()
            ->dividedBy($this->period->balanceSheet->totalCurrentLiabilities)
            ->toMoney()
            ->toFloat();
    }

    private function currentRatio(): float
    {
        if ($this->period->balanceSheet->totalCurrentAssets->isZero()) {
            return 0;
        }

        return $this->period->balanceSheet->totalCurrentAssets->toRational()
            ->dividedBy($this->period->balanceSheet->totalCurrentLiabilities)
            ->toMoney()
            ->toFloat();
    }

    private function quickRatio(): float
    {
        if ($this->period->balanceSheet->totalCurrentLiabilities->isZero()) {
            return 0;
        }

        return $this->period->balanceSheet->totalCurrentAssets
            ->minus($this->period->balanceSheet->inventory)
            ->toRational()
            ->dividedBy($this->period->balanceSheet->totalCurrentLiabilities)
            ->toMoney()
            ->toFloat();
    }
}
