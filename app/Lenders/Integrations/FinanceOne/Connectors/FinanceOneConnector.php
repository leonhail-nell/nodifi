<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Connectors;

use Saloon\Http\Connector;
use Saloon\Traits\Plugins\AcceptsJson;

class FinanceOneConnector extends Connector
{
    use AcceptsJson;

    public function resolveBaseUrl(): string
    {
        return config('services.finance-one.url');
    }
}
