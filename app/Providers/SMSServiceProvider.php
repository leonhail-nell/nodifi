<?php

declare(strict_types=1);

namespace App\Providers;

use App\SMS\SMS;
use Illuminate\Support\ServiceProvider;
use Twilio\Rest\Client;

class SMSServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(Client::class, fn () => new Client(config('sms.twilio.sid'), config('sms.twilio.token')));

        $this->app->bind(SMS::class, config('sms.provider'));
    }
}
