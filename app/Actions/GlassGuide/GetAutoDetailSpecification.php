<?php

namespace App\Actions\GlassGuide;

use App\Data\GlassGuide\AutoDetailsSpecificationData;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Cache\Repository;
use Illuminate\Contracts\Cache\Factory;

class GetAutoDetailSpecification
{
    public function __construct(
        private Client $client,
        private Factory $cache,
        private Repository $config
    ) {
    }

    /**
     * @return \App\Data\GlassGuide\AutoDetailSpecificationData Car data.
     */
    public function __invoke(GlassGuidePageRequest $request)
    {
        if (! $this->valid($request)) {
            return AutoDetailsSpecificationData::empty();
        }

        return $this->cache->store('file')->remember(
            sprintf('glassguide.getAutoDetailsSpecification.%s', $request->input('nvic')),
            $this->config->get('services.glassguide.data_ttl'),
            fn () => $this->client->getAutoDetailsSpecification($request->input('nvic')));
    }

    private function valid(GlassGuidePageRequest $request): bool
    {
        return $request->has('nvic');
    }
}
