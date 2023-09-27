<?php

namespace App\Box\Connector;

use Saloon\Http\Connector;

class BoxAuthenticationConnector extends Connector
{
    public function resolveBaseUrl(): string
    {
        return config('boxapi.auth_url');
    }
}
