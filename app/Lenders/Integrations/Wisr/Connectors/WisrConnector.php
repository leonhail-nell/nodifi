<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Connectors;

use Saloon\Http\Connector;
use Saloon\Traits\Plugins\AcceptsJson;

class WisrConnector extends Connector
{
    use AcceptsJson;

    public function resolveBaseUrl(): string
    {
        return config('services.wisr.url');
    }

    public function defaultHeaders(): array
    {
        return [
            'subscription-key' => config('services.wisr.subscription-key'),
        ];
    }
}
