<?php

namespace App\SMS\Connector;

use Sammyjo20\Saloon\Http\SaloonConnector;

class MagicSMSConnector extends SaloonConnector
{
    public function defineBaseUrl(): string
    {
        return config('sms.url');
    }
}
