<?php

declare(strict_types=1);

namespace App\SMS;

use Twilio\Rest\Client;

class Twilio implements SMS
{
    public function __construct(private Client $client) {}

    public function send(string $to, string $message, string $sender = 'Nodifi'): bool
    {
        $message = $this->client->messages->create(
            $to,
            [
                'from' => config('sms.twilio.from'),
                'body' => $message,
            ]
        );

        return is_null($message->errorCode);
    }
}
