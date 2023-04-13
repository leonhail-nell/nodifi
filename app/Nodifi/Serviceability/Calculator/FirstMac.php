<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Serviceability\Calculator\Hems\Macquarie;

class FirstMac extends Macquarie
{
    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::firstMac();
    }
}
