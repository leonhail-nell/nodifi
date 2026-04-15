<?php

use App\SMS\SMSMagic;

return [
    'provider' => env('SMS_PROVIDER_CLASS', SMSMagic::class),
    'smsmagic' => [
        'api_key' => env('SMS_API_KEY'),
        'url' => env('SMS_API_URL', 'https://api.sms-magic.com/v1/'),
    ],
    'twilio' => [
        'sid' => env('TWILIO_SID'),
        'token' => env('TWILIO_TOKEN'),
        'from' => env('TWILIO_FROM'),
    ],
];
