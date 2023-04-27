<?php

namespace App\Box\Connector;

use Sammyjo20\Saloon\Http\SaloonConnector;

class BoxConnector extends SaloonConnector
{
    public function defineBaseUrl(): string
    {
        return config('boxapi.url');
    }
}
