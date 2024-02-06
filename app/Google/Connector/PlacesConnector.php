<?php

declare(strict_types=1);

namespace App\Google\Connector;

use Saloon\Contracts\PendingRequest;
use Saloon\Http\Connector;
use Saloon\Traits\Plugins\AlwaysThrowOnErrors;

class PlacesConnector extends Connector
{
    use AlwaysThrowOnErrors;

    public function resolveBaseUrl(): string
    {
        return config('services.google-places.places_url');
    }

    public function boot(PendingRequest $pendingRequest): void
    {
        $pendingRequest
            ->query()
            ->add('key', config('services.google-places.api_key'))
            ->add('fields', config('services.google-places.field_scopes'));
    }
}
