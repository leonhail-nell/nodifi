<?php

declare(strict_types=1);

namespace App\SMS;

interface SMS
{
    public function send(string $to, string $message, string $sender = 'Nodifi'): bool;
}
