<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\NowFinance\Connectors;

use Saloon\Http\Connector;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Plugins\AcceptsJson;

class NowFinanceConnector extends Connector
{
    use AcceptsJson;
    use HasJsonBody;

    public function resolveBaseUrl(): string
    {
        return config('services.now-finance.url');
    }
}
