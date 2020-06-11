<?php

namespace App\Http\Helpers;

class RouteHelpers 
{
    static function isCLI() {
        return strpos(php_sapi_name(), 'cli') != false;
    }    
}