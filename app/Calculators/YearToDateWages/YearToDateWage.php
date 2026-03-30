<?php

declare(strict_types=1);

namespace App\Calculators\YearToDateWages;

use App\Calculators\YearToDateWages\Data\YTDWage;
use App\Calculators\YearToDateWages\Enums\Frequency;
use App\Nodifi\Money\Money;

class YearToDateWage
{
    public function __construct(
        protected YTDWage $wage,
    ) {}

    public function amountPerCycle(): Money
    {
        if ($this->numberOfCycle() <= 0) {
            return Money::make(0);
        }

        return Money::make(round(
            $this->wage->income->toDecimal() /
            $this->numberOfCycle(), 2
        ));
    }

    public function annualisedAmount(): Money
    {
        return Money::make(
            $this->amountPerCycle()->toDecimal() * $this->wage->frequency->toAnnualCycle()
        );
    }

    public function ytdMonthly(): Money
    {
        if ($this->wage->income->toDecimal() <= 0) {
            return Money::make(0);
        }

        return Money::make(
            round($this->annualisedAmount()->toDecimal() / 12, 2
            ));
    }

    private function weeklyAndFortnightly(): int
    {
        $start = $this->wage->midYearStartDate ?: $this->wage->financialYearStart;

        return (int) ceil(
            ($start)->diffInDays($this->wage->paidToDate, absolute: true) / $this->wage->frequency->toDaysCycle()
        );
    }

    private function monthly(): int
    {
        $monthlyCycle = $this->wage->paidToDate->month > 6
            ? $this->wage->paidToDate->subMonthsNoOverflow(6)->month
            : $this->wage->paidToDate->addMonthsNoOverflow(6)->month;

        if ($this->wage->midYearStartDate) {
            $midYearMonthlyCycle = $this->wage->midYearStartDate->month < 7
                ? $this->wage->midYearStartDate->addMonthsNoOverflow(6)->month
                : $this->wage->midYearStartDate->subMonthsNoOverflow(7)->month % 12;

            return $monthlyCycle - $midYearMonthlyCycle;
        }

        return $monthlyCycle;
    }

    private function biMonthly(): int
    {
        $day = $this->wage->paidToDate->day;

        return ($this->monthly() * 2) - ($day > 14 ? 0 : 1);
    }

    private function numberOfCycle(): int
    {
        return match ($this->wage->frequency) {
            Frequency::Weekly => $this->weeklyAndFortnightly(),
            Frequency::Fortnightly => $this->weeklyAndFortnightly(),
            Frequency::BiMonthly => $this->biMonthly(),
            default => $this->monthly(),
        };
    }
}
