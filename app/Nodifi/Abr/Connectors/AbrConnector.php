<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Connectors;

use Saloon\Http\Connector;

class AbrConnector extends Connector
{
    public function resolveBaseUrl(): string
    {
        return config('services.abr.base_url');
    }

    public function defaultQuery(): array
    {
        return [
            'authenticationGuid' => config('services.abr.auth_guid'),
        ];
    }

    public function defaultHeaders(): array
    {
        return [
            'Content-Type' => 'text/xml',
            'Accept' => 'text/xml',
        ];
    }
}
