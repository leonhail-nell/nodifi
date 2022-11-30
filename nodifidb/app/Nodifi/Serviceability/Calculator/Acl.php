<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Money\Money;
use App\Nodifi\Serviceability\Calculator\Hems\Macquarie;

class Acl extends Macquarie
{
    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::acl();
    }

    public function minimumRentSingle(): Money
    {
        return Money::make(441);
    }

    public function minimumRentPartnered(): Money
    {
        return Money::make(882);
    }

    public function mortgageMultiplier(): string
    {
        return '0';
    }
}
