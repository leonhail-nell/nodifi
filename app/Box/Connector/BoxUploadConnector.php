<?php

namespace App\Box\Connector;

use Sammyjo20\Saloon\Http\SaloonConnector;

class BoxUploadConnector extends SaloonConnector
{
    public function defineBaseUrl(): string
    {
        return config('boxapi.upload_url');
    }
}
