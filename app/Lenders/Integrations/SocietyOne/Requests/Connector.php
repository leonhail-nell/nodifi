<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Requests;

use Sammyjo20\Saloon\Http\SaloonConnector;
use Sammyjo20\Saloon\Traits\Plugins\AcceptsJson;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class Connector extends SaloonConnector
{
    use AcceptsJson;
    use HasJsonBody;

    public function defineBaseUrl(): string
    {
        return config('services.society-one.url');
    }
}
