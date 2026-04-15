<?php

declare(strict_types=1);

namespace App\Actions\GlassGuide;

use App\Data\GlassGuide\ManufacturerData;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Cache\Repository as CacheRepository;
use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Support\Facades\Date;

class GetManufacturers
{
    public function __construct(
        private Client $client,
        private CacheRepository $cache,
        private ConfigRepository $config,
    ) {}

    /**
     * @return ManufacturerData[] Car manufacturers from Glass's Guide.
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
        return $this->cache->remember(
            sprintf('glassguide.getManufacturers.%s', $year),
            Date::now()->addSeconds($this->config->get('services.glassguide.data_ttl')),
            fn () => $this->client->getManufacturers($year)
        );
    }
}
