<?php

declare(strict_types=1);

namespace App\Actions\GlassGuide;

use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Cache\Repository as CacheRepository;
use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Support\Facades\Date;

class GetYears
{
    public function __construct(
        private Client $client,
        private CacheRepository $cache,
        private ConfigRepository $config,
    ) {
    }

    /**
     * @return string[] The years available to Glass's Guide.
     */
    public function __invoke(): array
    {
        return $this->cache->remember(
            'glassguide.getYears',
            Date::now()->addSeconds($this->config->get('services.glassguide.data_ttl')),
            fn () => $this->client->getYears()
        );
    }
}
