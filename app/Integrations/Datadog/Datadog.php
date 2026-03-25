<?php

declare(strict_types=1);

namespace App\Integrations\Datadog;

use Illuminate\Container\Attributes\Config;
use Saloon\Http\Connector;
use SensitiveParameter;

class Datadog extends Connector
{
    public function __construct(
        #[SensitiveParameter]
        #[Config('services.datadog.api_key')]
        private readonly string $apiKey,
        #[Config('services.datadog.site')]
        private readonly string $site = 'datadoghq.com',
    ) {}

    public function resolveBaseUrl(): string
    {
        return "https://api.{$this->site}";
    }

    protected function defaultHeaders(): array
    {
        return [
            'DD-API-KEY' => $this->apiKey,
        ];
    }
}
