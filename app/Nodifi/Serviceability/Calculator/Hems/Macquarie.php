<?php

namespace App\Nodifi\Serviceability\Calculator\Hems;

use App\Nodifi\Serviceability\Calculator\Calculator;
use App\Nodifi\Serviceability\Calculator\Concerns\HasHemsLookup;

abstract class Macquarie extends Calculator
{
    use HasHemsLookup;
}
