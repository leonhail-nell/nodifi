<?php

declare(strict_types=1);

namespace App\Actions\GlassGuide;

use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Cache\Repository;
use Illuminate\Contracts\Cache\Factory;

class GetModels
{
    public function __construct(
        private Client $client,
        private Factory $cache,
        private Repository $config
    ) {
    }

    /**
     * @return \App\Data\GlassGuide\ModelData[] Car models from Glass's Guide.
     */
    public function __invoke(GlassGuidePageRequest $request)
    {
        if (! $this->valid($request)) {
            return [];
        }

        return $this->cache->store('file')->remember(
            sprintf('glassguide.getModels.%s.%s', $request->input('year'), $request->input('manufacturer')),
            $this->config->get('services.glassguide.data_ttl'),
            fn () => $this->client->getModels($request->input('year'), $request->input('manufacturer'))
        );
    }

    private function valid(GlassGuidePageRequest $request): bool
    {
        return $request->filled('year') && $request->filled('manufacturer');
    }
}
