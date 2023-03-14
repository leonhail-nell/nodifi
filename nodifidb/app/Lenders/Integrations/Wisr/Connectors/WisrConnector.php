<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Connectors;

use Sammyjo20\Saloon\Http\SaloonConnector;
use Sammyjo20\Saloon\Traits\Plugins\AcceptsJson;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class WisrConnector extends SaloonConnector
{
    use AcceptsJson;
    use HasJsonBody;

    public function defineBaseUrl(): string
    {
        return config('services.wisr.url');
    }

    public function defaultHeaders(): array
    {
        return [
            'subscription-key' => config('services.wisr.subscription-key'),
            'partner-company-id' => config('services.wisr.partner-company-id'),
        ];
    }
}
