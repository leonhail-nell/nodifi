<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Money\Money;
use App\Nodifi\Serviceability\Calculator\Concerns\HasHemsLookup;

class Plenti extends Calculator
{
    use HasHemsLookup;

    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::plenti();
    }

    public function minimumRentSingle(): Money
    {
        return Money::make(600);
    }

    public function minimumRentPartnered(): Money
    {
        return Money::make(600);
    }

    public function mortgageMultiplier(): string
    {
        return '0.04';
    }
}
