<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Connectors;

use Sammyjo20\Saloon\Http\SaloonConnector;
use Sammyjo20\Saloon\Traits\Plugins\AcceptsJson;

class Money3Connector extends SaloonConnector
{
    use AcceptsJson;

    public function defineBaseUrl(): string
    {
        return config('services.money-3.url');
    }
}
