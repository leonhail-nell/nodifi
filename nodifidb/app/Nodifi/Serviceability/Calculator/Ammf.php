<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Money\Money;
use App\Nodifi\Serviceability\Calculator\Hems\Macquarie;

class Ammf extends Macquarie
{
    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::ammf();
    }

    public function minimumRentSingle(): Money
    {
        return Money::make(0);
    }

    public function minimumRentPartnered(): Money
    {
        return Money::make(0);
    }
}
