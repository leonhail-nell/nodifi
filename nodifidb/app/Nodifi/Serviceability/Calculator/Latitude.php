<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Serviceability\Calculator\Concerns\HasHemsLookup;

class Latitude extends Calculator
{
    use HasHemsLookup;

    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::latitude();
    }
}
