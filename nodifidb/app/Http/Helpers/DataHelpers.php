<?php

namespace App\Http\Helpers;

use App\Http\Controllers\EventLogController;


class DataHelpers
{
    public static function maxString($maxLength, $string)
    {
        return mb_strimwidth($string, 0, $maxLength, "...");
    }

    public static function eventLog($data)
    {

        $elc = new EventLogController();
        $saved = $elc->create($data);

        return $saved;
    }
}
