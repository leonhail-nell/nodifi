<?php

namespace App\Nodifi\Facades;

use App\Nodifi\SMS\FakeSendSMS;
use Illuminate\Support\Facades\Facade;

class SmsSender extends Facade
{
    public static function fake()
    {
        static::swap($fake = new FakeSendSMS);

        return $fake;
    }

    protected static function getFacadeAccessor()
    {
        return 'sms.sender';
    }
}
