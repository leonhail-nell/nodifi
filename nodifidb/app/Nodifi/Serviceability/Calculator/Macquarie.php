<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Money\Money;
use App\Nodifi\Serviceability\Calculator\Hems\Macquarie as MacquarieHems;

class Macquarie extends MacquarieHems
{
    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::macquarie();
    }

    public function minimumRentPartnered(): Money
    {
        return Money::make(680);
    }

    public function minimumRentSingle(): Money
    {
        return Money::make(680);
    }

    public function mortgageMultiplier(): string
    {
        return '0.061';
    }
}
