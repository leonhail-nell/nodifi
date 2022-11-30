<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Money\Money;
use App\Nodifi\Serviceability\Calculator\Hems\Macquarie;

class NowFinance extends Macquarie
{
    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::nowFinance();
    }

    public function minimumRentSingle(): Money
    {
        return Money::make(169);
    }

    public function minimumRentPartnered(): Money
    {
        return Money::make(169);
    }
}
