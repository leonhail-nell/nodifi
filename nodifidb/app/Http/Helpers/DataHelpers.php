<?php

namespace App\Http\Helpers;

class DataHelpers
{
    public static function maxString($maxLength, $string)
    {
        return mb_strimwidth($string, 0, $maxLength, "...");
    }

}
