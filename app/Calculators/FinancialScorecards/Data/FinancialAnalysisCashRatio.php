<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FinancialAnalysisCashRatio extends Data
{
    public readonly float $workingCapitalDays;

    public function __construct(
        public readonly string $year,
        public readonly float $receivableDays,
        public readonly float $inventoryDays,
        public readonly float $payablesDays,
        public readonly bool $isAnnualised,
    ) {
        $this->workingCapitalDays = $this->workingCapitalDays();
    }

    public static function fromPeriod(Period $period): self
    {
        return new static(
            year: $period->year,
            receivableDays: static::receivableDays($period),
            inventoryDays: static::inventoryDays($period),
            payablesDays: static::payablesDays($period),
            isAnnualised: $period->isAnnualised(),
        );
    }

    private static function receivableDays(Period $period): float
    {
        if (! $period->balanceSheet?->accountsReceivable) {
            return 0;
        }

        if ($period->operatingRevenue->isZero()) {
            return 0;
        }

        return $period->balanceSheet->accountsReceivable->toRational()
            ->dividedBy($period->operatingRevenue)
            ->multipliedBy($period->numberOfDays)
            ->toMoney()
            ->toFloat();
    }

    private static function inventoryDays(Period $period): float
    {
        if (! $period->balanceSheet?->inventory) {
            return 0;
        }

        if ($period->costOfGoodsSold->isZero()) {
            return 0;
        }

        return $period->balanceSheet->inventory->toRational()
            ->dividedBy($period->costOfGoodsSold)
            ->multipliedBy($period->numberOfDays)
            ->toMoney()
            ->toFloat();
    }

    private static function payablesDays(Period $period): float
    {
        if (! $period->balanceSheet?->accountsPayable) {
            return 0;
        }

        if ($period->costOfGoodsSold->isZero()) {
            return 0;
        }

        return $period->balanceSheet->accountsPayable->toRational()
            ->dividedBy($period->costOfGoodsSold)
            ->multipliedBy($period->numberOfDays)
            ->toMoney()
            ->toFloat();
    }

    private function workingCapitalDays(): float
    {
        return $this->receivableDays + $this->inventoryDays - $this->payablesDays;
    }
}
