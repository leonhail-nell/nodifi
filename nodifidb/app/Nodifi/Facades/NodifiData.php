<?php

namespace App\Nodifi\Facades;

use Illuminate\Support\Facades\Facade;

class NodifiData extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'nodifi.data';
    }
}
