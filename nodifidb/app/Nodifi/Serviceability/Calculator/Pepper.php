<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Money\Money;
use App\Nodifi\Serviceability\Calculator\Concerns\HasHemsLookup;

class Pepper extends Calculator
{
    use HasHemsLookup;

    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::pepper();
    }

    public function minimumRentSingle(): Money
    {
        return Money::make(680);
    }

    public function minimumRentPartnered(): Money
    {
        return Money::make(680);
    }
}
