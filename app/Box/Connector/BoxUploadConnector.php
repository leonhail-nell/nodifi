<?php

namespace App\Box\Connector;

class BoxUploadConnector extends BoxConnector
{
    public function resolveBaseUrl(): string
    {
        return config('boxapi.upload_url');
    }
}
