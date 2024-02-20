<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use Saloon\Http\Connector as BaseConnector;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Plugins\AcceptsJson;

class Connector extends BaseConnector
{
    use AcceptsJson;
    use HasJsonBody;

    public function __construct(
        private string $baseUrl,
        private string $subscriptionKey,
    ) {
    }

    public function setSubscriptionKey(string $subscriptionKey): self
    {
        $this->subscriptionKey = $subscriptionKey;

        return $this;
    }

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function defaultHeaders(): array
    {
        return [
            'Ocp-Apim-Subscription-Key' => $this->subscriptionKey,
        ];
    }
}
