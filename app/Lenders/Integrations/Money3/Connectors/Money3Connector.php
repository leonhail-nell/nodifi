<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Connectors;

use Saloon\Http\Connector;
use Saloon\Traits\Plugins\AcceptsJson;

class Money3Connector extends Connector
{
    use AcceptsJson;

    public function resolveBaseUrl(): string
    {
        return config('services.money-3.url');
    }
}
