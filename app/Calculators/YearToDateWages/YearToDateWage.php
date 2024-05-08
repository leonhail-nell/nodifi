<?php

declare(strict_types=1);

namespace App\Calculators\YearToDateWages;

use App\Calculators\YearToDateWages\Data\YTDWage;
use App\Calculators\YearToDateWages\Enums\Frequency;
use App\Nodifi\Money\Money;
use Carbon\Carbon;

class YearToDateWage
{
    public function __construct(
        protected YTDWage $wage,
    ) {
    }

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
        return (int) ceil(
            Carbon::parse($this->wage->financialYearStart)->diffInDays($this->wage->paidToDate) /
            $this->wage->frequency->toDaysCycle()
        );
    }

    private function monthly(): int
    {
        $date = Carbon::parse($this->wage->paidToDate)->format('m');

        return $date > 6 ? ($date - 6) : $date + 6;
    }

    private function biMonthly(): int
    {
        $day = Carbon::parse($this->wage->paidToDate)->format('d');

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
