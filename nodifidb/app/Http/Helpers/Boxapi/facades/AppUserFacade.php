<?php

namespace App\Http\Helpers\Boxapi\Facades;

use Illuminate\Support\Facades\Facade;

class AppUserFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'boxappuser';
    }
}
