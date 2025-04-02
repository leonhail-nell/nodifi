<?php

declare(strict_types=1);

namespace App\SMS;

use Illuminate\Support\Facades\Mail;

class EmailSMS implements SMS
{
    public function send(string $to, string $message, string $sender = 'Nodifi'): bool
    {
        Mail::raw($message, fn ($m) => $m->to("{$to}@sms.test")->subject("From {$sender}"));

        return true;
    }
}
