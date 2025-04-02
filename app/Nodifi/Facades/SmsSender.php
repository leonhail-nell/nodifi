<?php

namespace App\Nodifi\Facades;

use App\Nodifi\SMS\FakeSendSMS;
use App\Nodifi\SMS\SendSMS;
use Illuminate\Support\Facades\Facade;

/**
 * @method static array send(array $params, bool $success = true)
 * @method static void assertSent(array|\Closure $sendable, int|null $times = null)
 * @method static void assertSentTimes(array|\Closure $sendable, int $times = null)
 * @method static void assertNotSent(array|\Closure $sendable)
 * @method static void assertNothingSent()
 * @method static void sent(array|\Closure $sendable, \Closure|null $callback = null)
 * @method static void hasSent(array|\Closure $sendable)
 * @method static \Illuminate\Support\Collection smsOf(array|\Closure $sendable)
 *
 * @see \App\Nodifi\SMS\FakeSendSMS
 */
class SmsSender extends Facade
{
    public static function fake(): FakeSendSMS
    {
        static::swap($fake = new FakeSendSMS());

        return $fake;
    }

    protected static function getFacadeAccessor()
    {
        return SendSMS::class;
    }
}
