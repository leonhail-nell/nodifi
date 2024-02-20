<?php

declare(strict_types=1);

namespace App\Google\Actions;

use App\Google\Data\Place;
use App\Google\SaloonRequests\PlacesRequest;
use Illuminate\Cache\Repository as CacheRepository;
use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Support\Facades\Date;

class GetAddressDetails
{
    public function __construct(
        private CacheRepository $cache,
        private ConfigRepository $config,
    ) {
    }

    public function __invoke(string $placeId): Place
    {
        return $this->cache->remember(
            "google.places.address-details:{$placeId}",
            Date::now()->addSeconds($this->config->get('services.google-places.data_ttl')),
            fn () => PlacesRequest::make($placeId)->send()->dto()
        );
    }
}
