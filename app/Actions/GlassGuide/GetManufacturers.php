<?php

declare(strict_types=1);

namespace App\Actions\GlassGuide;

use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Cache\Repository;
use Illuminate\Contracts\Cache\Factory;

class GetManufacturers
{
    public function __construct(
        private Client $client,
        private Factory $cache,
        private Repository $config
    ) {
    }

    /**
     * @return \App\Data\GlassGuide\Client\ManufacturerData[] Car manufacturers from Glass's Guide.
     */
    public function __invoke(GlassGuidePageRequest $request): array
    {
        return $request->whenHas(
            'year',
            fn ($year) => $this->getData($year),
            fn () => []
        );
    }

    private function getData(string $year): array
    {
        return $this->cache->store('file')->remember(
            sprintf('glassguide.getManufacturers.%s', $year),
            $this->config->get('services.glassguide.data_ttl'),
            fn () => $this->client->getManufacturers($year)
        );
    }
}
