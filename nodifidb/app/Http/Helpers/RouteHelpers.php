<?php

namespace App\Http\Helpers;

class RouteHelpers 
{
    static function isCLI() {
        return PHP_SAPI == "cli";
    }    
}