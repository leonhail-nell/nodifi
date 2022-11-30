<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Money\Money;
use App\Nodifi\Serviceability\Calculator\Hems\Wisr as WisrHems;

class Wisr extends WisrHems
{
    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::wisr();
    }

    public function minimumRentPartnered(): Money
    {
        return Money::make(500);
    }

    public function minimumRentSingle(): Money
    {
        return Money::make(500);
    }
}
