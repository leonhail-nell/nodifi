<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Connectors;

use Saloon\Http\Connector;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Plugins\AcceptsJson;

class MacquarieConnector extends Connector
{
    use AcceptsJson;
    use HasJsonBody;

    public function resolveBaseUrl(): string
    {
        return config('services.macquarie.url');
    }
}
