<?php

declare(strict_types=1);

namespace App\Actions\GlassGuide;

use App\Data\GlassGuide\ModelData;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Cache\Repository as CacheRepository;
use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Support\Facades\Date;

class GetModels
{
    public function __construct(
        private Client $client,
        private CacheRepository $cache,
        private ConfigRepository $config,
    ) {}

    /**
     * @return ModelData[] Car models from Glass's Guide.
     */
    public function __invoke(GlassGuidePageRequest $request)
    {
        if (! $this->valid($request)) {
            return [];
        }

        return $this->cache->remember(
            sprintf('glassguide.getModels.%s.%s', $request->input('year'), $request->input('manufacturer')),
            Date::now()->addSeconds($this->config->get('services.glassguide.data_ttl')),
            fn () => $this->client->getModels($request->input('year'), $request->input('manufacturer'))
        );
    }

    private function valid(GlassGuidePageRequest $request): bool
    {
        return $request->filled('year')
            && $request->filled('manufacturer');
    }
}
