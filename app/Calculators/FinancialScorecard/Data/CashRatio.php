<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecard\Data;

use App\Data\Data;

class CashRatio extends Data
{
    public readonly float $workingCapitalDays;

    public readonly float $receivableDays;

    public readonly float $inventoryDays;

    public readonly float $payablesDays;

    public function __construct(private Period $period)
    {
        $this->receivableDays = $this->receivableDays();
        $this->inventoryDays = $this->inventoryDays();
        $this->payablesDays = $this->payablesDays();
        $this->workingCapitalDays = $this->workingCapitalDays();
    }

    public static function fromPeriod(Period $period): self
    {
        return new static($period);
    }

    public function receivableDays(): float
    {
        if (! $this->period->balanceSheet?->accountsReceivable) {
            return 0;
        }

        return $this->period->balanceSheet->accountsReceivable->toRational()
            ->dividedBy($this->period->operatingRevenue)
            ->multipliedBy($this->period->numberOfDays)
            ->toMoney()
            ->toFloat();
    }

    public function inventoryDays(): float
    {
        if (! $this->period->balanceSheet?->inventory) {
            return 0;
        }

        return $this->period->balanceSheet->inventory->toRational()
            ->dividedBy($this->period->costOfGoodsSold)
            ->multipliedBy($this->period->numberOfDays)
            ->toMoney()
            ->toFloat();
    }

    public function payablesDays(): float
    {
        if (! $this->period->balanceSheet?->accountsPayable) {
            return 0;
        }

        return $this->period->balanceSheet->accountsPayable->toRational()
            ->dividedBy($this->period->costOfGoodsSold)
            ->multipliedBy($this->period->numberOfDays)
            ->toMoney()
            ->toFloat();
    }

    public function workingCapitalDays(): float
    {
        return $this->receivableDays + $this->inventoryDays - $this->payablesDays;
    }
}
