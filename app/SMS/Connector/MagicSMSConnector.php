<?php

declare(strict_types=1);

namespace App\SMS\Connector;

use Saloon\Http\Connector;

class MagicSMSConnector extends Connector
{
    public function resolveBaseUrl(): string
    {
        return config('sms.url');
    }
}
