<?php

declare(strict_types=1);

namespace App\Google\Connector;

use Saloon\Contracts\PendingRequest;
use Saloon\Contracts\Response;
use Saloon\Http\Connector;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;

class AutocompleteConnector extends Connector
{
    use AlwaysThrowOnErrors;

    public function resolveBaseUrl(): string
    {
        return config('services.google-places.autocomplete_url');
    }

    public function hasRequestFailed(Response $response): ?bool
    {
        return ! in_array($response->json('status'), ['OK', 'ZERO_RESULTS']);
    }

    public function boot(PendingRequest $pendingRequest): void
    {
        $pendingRequest
            ->query()
            ->add('key', config('services.google-places.api_key'))
            ->add('components', config('services.google-places.country_scopes'));
    }
}
