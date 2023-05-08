<?php

namespace App\Actions\GlassGuide;

use App\Actions\GlassGuide\Concerns\CalculatesActualKilometers;
use App\Data\GlassGuide\AutoDetailsData;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Cache\Repository;
use Illuminate\Contracts\Cache\Factory;

class GetAutoDetails
{
    use CalculatesActualKilometers;

    public function __construct(
        private Client $client,
        private Factory $cache,
        private Repository $config
    ) {
    }

    /**
     * @return \App\Data\GlassGuide\AutoDetailsData[] Car variants from Glass's Guide.
     */
    public function __invoke(GlassGuidePageRequest $request)
    {
        if (! $this->valid($request)) {
            return [];
        }

        return $this->cache->store('file')->remember(
            sprintf('glassguide.getAutoDetails.%s.%s.%s.%s', $request->input('year'), $request->input('manufacturer'), $request->input('model'), $request->input('variant')),
            $this->config->get('services.glassguide.data_ttl'),
            fn () => $this->retrieveData($request)
        );
    }

    private function valid(GlassGuidePageRequest $request): bool
    {
        return $request->has('year')
            && $request->has('manufacturer')
            && $request->input('model');
    }

    private function retrieveData(GlassGuidePageRequest $request)
    {
        return collect($this->client->getAutoDetails(
            $request->input('year'),
            $request->input('manufacturer'),
            $request->input('model'),
            $request->input('variant', ''))
        )
        ->map(function (AutoDetailsData $autoDetail) {
            $autoDetail->actualKilometers = $this->calculateActualKilometers(
                $autoDetail->releaseDate,
                $autoDetail->averageKilometers,
                $autoDetail->averageKilometersFor,
                $autoDetail->averageKilometersThen
            );

            return $autoDetail;
        })
        ->sortBy('name')
        ->toArray();
    }
}
