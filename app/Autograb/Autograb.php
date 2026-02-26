<?php

declare(strict_types=1);

namespace App\Autograb;

use App\Autograb\Resources\Facets;
use App\Autograb\Resources\Vehicles;
use Illuminate\Container\Attributes\Config;
use Saloon\Http\Connector;
use Saloon\Traits\Plugins\AcceptsJson;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;
use SensitiveParameter;

class Autograb extends Connector
{
    use AcceptsJson;
    use AlwaysThrowOnErrors;

    public function __construct(
        #[Config('services.autograb.base_url')]
        protected readonly string $baseUrl = '',
        #[SensitiveParameter]
        #[Config('services.autograb.api_key')]
        protected readonly string $apiKey = '',
    ) {}

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function defaultHeaders(): array
    {
        return [
            'ApiKey' => $this->apiKey,
        ];
    }

    public function facets(): Facets
    {
        return new Facets($this);
    }

    public function vehicles(): Vehicles
    {
        return new Vehicles($this);
    }
}
