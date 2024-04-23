<?php

declare(strict_types=1);

namespace App\Equifax\Connectors;

use App\Equifax\Responses\EquifaxResponse;
use Saloon\Http\Connector;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;

class EquifaxConnector extends Connector
{
    use AlwaysThrowOnErrors;

    protected ?string $response = EquifaxResponse::class;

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
