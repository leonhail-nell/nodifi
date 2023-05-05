<?php

namespace App\Actions\GlassGuide;

use App\Data\GlassGuide\KilometersAdjustmentData;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Cache\Repository;
use Illuminate\Contracts\Cache\Factory;

class GetAutoDetailKilometersAdjustment
{
    public function __construct(
        private Client $client,
        private Factory $cache,
        private Repository $config
    ) {
    }

    /**
     * @return \App\Data\GlassGuide\KilometersAdjustmentData Kilometers adjustment data.
     */
    public function __invoke(GlassGuidePageRequest $request)
    {
        if (! $this->valid($request)) {
            return KilometersAdjustmentData::empty();
        }

        return $this->cache->store('file')->remember(
            sprintf('glassguide.getKilometersAdjustment.%s.%s.%s', $request->input('nvic'), $request->input('averagekm'), $request->input('actualkm')),
            $this->config->get('services.glassguide.data_ttl'),
            fn () => $this->client->getKilometersAdjustment($request->input('nvic'), $request->input('averagekm'), $request->input('actualkm'))
        );
    }

    private function valid(GlassGuidePageRequest $request): bool
    {
        return $request->has('nvic')
            && $request->input('averagekm')
            && $request->input('actualkm');
    }
}
