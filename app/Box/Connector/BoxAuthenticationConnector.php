<?php

namespace App\Box\Connector;

use Sammyjo20\Saloon\Http\SaloonConnector;

class BoxAuthenticationConnector extends SaloonConnector
{
    public function defineBaseUrl(): string
    {
        return config('boxapi.auth_url');
    }
}
