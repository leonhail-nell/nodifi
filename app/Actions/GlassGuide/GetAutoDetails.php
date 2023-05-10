<?php

declare(strict_types=1);

namespace App\Actions\GlassGuide;

use App\Actions\GlassGuide\Concerns\CalculatesAverageKilometers;
use App\Data\GlassGuide\AutoDetailsData;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Cache\Repository;
use Illuminate\Contracts\Cache\Factory;

class GetAutoDetails
{
    use CalculatesAverageKilometers;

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
        return $request->filled('year')
            && $request->filled('manufacturer')
            && $request->filled('model');
    }

    private function retrieveData(GlassGuidePageRequest $request)
    {
        return collect($this->client->getAutoDetails(
            $request->input('year'),
            $request->input('manufacturer'),
            $request->input('model'),
            $request->input('variant', ''))
        )
        ->map(fn (AutoDetailsData $autoDetail) => AutoDetailsData::from([
            ...$autoDetail->all(),
            'calculatedKilometers' => $this->calculateAverageKilometers(
                $autoDetail->year,
                $autoDetail->averageKilometers,
                $autoDetail->averageKilometersFor,
                $autoDetail->averageKilometersThen
            ),
        ]))
        ->sortBy('name')
        ->all();
    }
}
