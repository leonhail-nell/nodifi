<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Connectors;

use Sammyjo20\Saloon\Http\SaloonConnector;
use Sammyjo20\Saloon\Traits\Plugins\AcceptsJson;

class FinanceOneConnector extends SaloonConnector
{
    use AcceptsJson;

    public function defineBaseUrl(): string
    {
        return config('services.finance-one.url');
    }
}
