<?php

namespace App\Actions\GlassGuide;

use App\Actions\GlassGuide\Concerns\CalculatesActualKilometers;
use App\Data\GlassGuide\AutoDetailsSpecificationData;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Cache\Repository;
use Illuminate\Contracts\Cache\Factory;

class GetAutoDetailsSpecification
{
    use CalculatesActualKilometers;

    public function __construct(
        private Client $client,
        private Factory $cache,
        private Repository $config
    ) {
    }

    /**
     * @return \App\Data\GlassGuide\AutoDetailsSpecificationData|null Car data.
     */
    public function __invoke(GlassGuidePageRequest $request): ?AutoDetailsSpecificationData
    {
        if (! $this->valid($request)) {
            return null;
        }

        return $this->cache->store('file')->remember(
            sprintf('glassguide.getAutoDetailsSpecification.%s', $request->input('nvic')),
            $this->config->get('services.glassguide.data_ttl'),
            fn () => $this->retrieveData($request)
        );
    }

    private function valid(GlassGuidePageRequest $request): bool
    {
        return $request->has('nvic');
    }

    private function retrieveData(GlassGuidePageRequest $request)
    {
        return tap(
            $this->client->getAutoDetailsSpecification($request->input('nvic')),
            function (AutoDetailsSpecificationData $autoDetails) {
                $autoDetails->actualKilometers = $this->calculateActualKilometers(
                    $autoDetails->year,
                    $autoDetails->averageKilometers,
                    $autoDetails->averageKilometersFor,
                    $autoDetails->averageKilometersThen
                );
            }
        );
    }
}
