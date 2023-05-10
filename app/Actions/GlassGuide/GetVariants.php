<?php

declare(strict_types=1);

namespace App\Actions\GlassGuide;

use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Config\Repository;
use Illuminate\Contracts\Cache\Factory;
use Illuminate\Support\Facades\Date;

class GetVariants
{
    public function __construct(
        private Client $client,
        private Factory $cache,
        private Repository $config
    ) {
    }

    /**
     * @return \App\Data\GlassGuide\VariantData[] Car variants from Glass's Guide.
     */
    public function __invoke(GlassGuidePageRequest $request)
    {
        if (! $this->valid($request)) {
            return [];
        }

        return $this->cache->store('file')->remember(
            sprintf('glassguide.getVariants.%s.%s.%s', $request->input('year'), $request->input('manufacturer'), $request->input('model')),
            Date::now()->addSeconds($this->config->get('services.glassguide.data_ttl')),
            fn () => $this->client->getVariants($request->input('year'), $request->input('manufacturer'), $request->input('model'))
        );
    }

    private function valid(GlassGuidePageRequest $request): bool
    {
        return $request->filled('year')
            && $request->filled('manufacturer')
            && $request->filled('model');
    }
}
