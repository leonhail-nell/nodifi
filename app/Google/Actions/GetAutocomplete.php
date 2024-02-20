<?php

declare(strict_types=1);

namespace App\Google\Actions;

use App\Google\SaloonRequests\AutocompleteRequest;
use Illuminate\Cache\Repository as CacheRepository;
use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\DataCollection;

class GetAutocomplete
{
    public function __construct(
        private CacheRepository $cache,
        private ConfigRepository $config,
    ) {
    }

    /**
     * @return \Spatie\LaravelData\DataCollection<array-key,\App\Google\Data\SimpleAddress>
     */
    public function __invoke(string $addressFragment): DataCollection
    {
        return $this->cache->remember(
            sprintf('google.places.autocomplete:%s', sha1($addressFragment)),
            Date::now()->addSeconds($this->config->get('services.google-places.data_ttl')),
            fn () => AutocompleteRequest::make($addressFragment)->send()->dto()
        );
    }
}
