<?php

declare(strict_types=1);

namespace App\Equifax\Connectors;

use Saloon\Http\Connector;

final class EquifaxIdentificationConnector extends Connector
{
    public function resolveBaseUrl(): string
    {
        return config('equifax.base_url');
    }

    public function defaultHeaders(): array
    {
        return [
            'Accept' => 'text/xml',
            'Content-Type' => 'text/xml; charset=utf-8',
        ];
    }

    protected function defaultConfig(): array
    {
        return [
            'timeout' => config('equifax.data_ttl'),
        ];
    }
}
