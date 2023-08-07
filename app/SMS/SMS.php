<?php

declare(strict_types=1);

namespace App\SMS;

use App\SMS\Requests\SendSMSRequest;

class SMS
{
    public function send(string $to, string $message, string $sender = 'Nodifi'): bool
    {
        return (new SendSMSRequest(
            to: $to,
            message: $message,
            senderId: $sender
        ))->send()->successful();
    }
}
