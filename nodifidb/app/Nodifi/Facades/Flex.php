<?php

namespace App\Nodifi\Facades;

use Illuminate\Support\Facades\Facade;

class Flex extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'nodifi.flex';
    }
}
