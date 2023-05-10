<?php

declare(strict_types=1);

namespace App\Actions\GlassGuide;

use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Config\Repository;
use Illuminate\Contracts\Cache\Factory;
use Illuminate\Support\Facades\Date;

class GetManufacturers
{
    public function __construct(
        private Client $client,
        private Factory $cache,
        private Repository $config
    ) {
    }

    /**
     * @return \App\Data\GlassGuide\ManufacturerData[] Car manufacturers from Glass's Guide.
     */
    public function __invoke(GlassGuidePageRequest $request): array
    {
        if (! $request->filled('year')) {
            return [];
        }

        return $this->getData($request->input('year'));
    }

    private function getData(string $year): array
    {
        return $this->cache->store('file')->remember(
            sprintf('glassguide.getManufacturers.%s', $year),
            Date::now()->addSeconds($this->config->get('services.glassguide.data_ttl')),
            fn () => $this->client->getManufacturers($year)
        );
    }
}
