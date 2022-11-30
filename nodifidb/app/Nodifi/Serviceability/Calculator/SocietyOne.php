<?php

namespace App\Nodifi\Serviceability\Calculator;

use App\Nodifi\Enum\LenderIdentifier;
use App\Nodifi\Serviceability\Calculator\Hems\Wisr as WisrHems;

class SocietyOne extends WisrHems
{
    public function lender(): LenderIdentifier
    {
        return LenderIdentifier::societyOne();
    }
}
