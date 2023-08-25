<?php

namespace App\Nodifi\Serviceability\Calculator\Concerns;

use App\Nodifi\Money\Money;
use Brick\Math\RoundingMode;

trait HasAccommodationExpenses
{
    public function applicableAccommodationExpense(): Money
    {
        $expense = $this->input->relationshipStatus->isSingle()
            ? $this->minimumRentSingle()
            : $this->minimumRentPartnered();

        return Money::max(
            $expense,
            $this->input->accommodationExpense,
            $this->mortgagePercentage()
        );
    }

    public function minimumRentPartnered(): Money
    {
        return Money::make(0);
    }

    public function minimumRentSingle(): Money
    {
        return Money::make(0);
    }

    public function mortgageMultiplier(): string
    {
        return '0';
    }

    public function mortgagePercentage(): Money
    {
        return $this
            ->input->ownerOccupiedMortgageBalance
            ->multipliedBy($this->mortgageMultiplier())
            ->dividedBy(12, RoundingMode::DOWN);
    }
}
