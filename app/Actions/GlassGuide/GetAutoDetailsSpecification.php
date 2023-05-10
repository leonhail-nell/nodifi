<?php

declare(strict_types=1);

namespace App\Actions\GlassGuide;

use App\Data\GlassGuide\AutoDetailsSpecificationData;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Config\Repository;
use Illuminate\Contracts\Cache\Factory;
use Illuminate\Support\Facades\Date;

class GetAutoDetailsSpecification
{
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
            Date::now()->addSeconds($this->config->get('services.glassguide.data_ttl')),
            fn () => $this->client->getAutoDetailsSpecification($request->input('nvic')),
        );
    }

    private function valid(GlassGuidePageRequest $request): bool
    {
        return $request->filled('nvic');
    }
}
