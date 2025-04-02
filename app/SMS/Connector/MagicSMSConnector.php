<?php

declare(strict_types=1);

namespace App\SMS\Connector;

use Saloon\Http\Connector;

class MagicSMSConnector extends Connector
{
    public ?int $tries = 5;

    public ?int $retryInterval = 1000;

    public ?bool $throwOnMaxTries = false;

    public function resolveBaseUrl(): string
    {
        return config('sms.smsmagic.url');
    }
}
