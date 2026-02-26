<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake\Concerns;

trait IdentifiesRequests
{
    protected function isFacetsRequest(): bool
    {
        $url = $this->request?->getUrl() ?? '';

        return str_contains($url, '/v2/vehicles/facets/')
            && ! str_contains($url, '/v2/vehicles/facets/search');
    }

    protected function isFacetsSearchRequest(): bool
    {
        return str_contains($this->request?->getUrl() ?? '', '/v2/vehicles/facets/search');
    }

    protected function isVehiclePhotosRequest(): bool
    {
        return str_contains($this->request?->getUrl() ?? '', '/photos');
    }

    protected function isVehicleRequest(): bool
    {
        $url = $this->request?->getUrl() ?? '';

        return (bool) preg_match('#/v2/vehicles/\d+$#', $url);
    }
}
