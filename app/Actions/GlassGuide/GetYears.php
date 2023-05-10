<?php

declare(strict_types=1);

namespace App\Actions\GlassGuide;

use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Config\Repository;
use Illuminate\Contracts\Cache\Factory;
use Illuminate\Support\Facades\Date;

class GetYears
{
    public function __construct(
        private Client $client,
        private Factory $cache,
        private Repository $config
    ) {
    }

    /**
     * @return string[] The years available to Glass's Guide.
     */
    public function __invoke(): array
    {
        return $this->cache->store('file')->remember(
            'glassguide.getYears',
            Date::now()->addSeconds($this->config->get('services.glassguide.data_ttl')),
            fn () => $this->client->getYears()
        );
    }
}
