<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Requests;

use Sammyjo20\Saloon\Http\SaloonConnector;
use Sammyjo20\Saloon\Traits\Plugins\AcceptsJson;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class Connector extends SaloonConnector
{
    use AcceptsJson;
    use HasJsonBody;

    public function __construct(
        private string $baseUrl,
        private string $subscriptionKey
    ) {
    }

    public function setSubscriptionKey(string $subscriptionKey): self
    {
        $this->subscriptionKey = $subscriptionKey;

        return $this;
    }

    public function defineBaseUrl(): string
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
