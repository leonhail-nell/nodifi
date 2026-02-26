<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake\Concerns;

trait InteractsWithRequest
{
    protected function getQueryParam(string $key): ?string
    {
        return $this->request?->query()->get($key);
    }

    protected function getVehicleIdFromUrl(): ?string
    {
        $url = $this->request?->getUrl() ?? '';

        if (preg_match('#/v2/vehicles/(\d+)$#', $url, $matches)) {
            return $matches[1];
        }

        return null;
    }
}
