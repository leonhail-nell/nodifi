<?php

namespace App\Http\Helpers;

class RouteHelpers
{
    public static function isCLI()
    {
        return PHP_SAPI == 'cli';
    }
}
