<?php

declare(strict_types=1);

namespace App\Actions\GlassGuide;

use App\Data\GlassGuide\AutoDetailsData;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Cache\Repository as CacheRepository;
use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Support\Facades\Date;

class GetAutoDetails
{
    public function __construct(
        private Client $client,
        private CacheRepository $cache,
        private ConfigRepository $config,
    ) {}

    /**
     * @return AutoDetailsData[] Car variants from Glass's Guide.
     */
    public function __invoke(GlassGuidePageRequest $request)
    {
        if (! $this->valid($request)) {
            return [];
        }

        return $this->cache->remember(
            sprintf('glassguide.getAutoDetails.%s.%s.%s.%s', $request->input('year'), $request->input('manufacturer'), $request->input('model'), $request->input('variant')),
            Date::now()->addSeconds($this->config->get('services.glassguide.data_ttl')),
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
            ->sortBy('name')
            ->all();
    }
}
