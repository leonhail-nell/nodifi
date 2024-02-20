<?php

declare(strict_types=1);

namespace App\Actions\GlassGuide;

use App\Data\GlassGuide\KilometersAdjustmentData;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use App\Nodifi\GlassGuide\Contracts\Client;
use Illuminate\Cache\Repository as CacheRepository;
use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Support\Facades\Date;

class GetKilometersAdjustment
{
    public function __construct(
        private Client $client,
        private CacheRepository $cache,
        private ConfigRepository $config,
    ) {
    }

    /**
     * @return \App\Data\GlassGuide\KilometersAdjustmentData|null Kilometers adjustment data.
     */
    public function __invoke(GlassGuidePageRequest $request): ?KilometersAdjustmentData
    {
        if (! $this->valid($request)) {
            return null;
        }

        return $this->cache->remember(
            sprintf('glassguide.getKilometersAdjustment.%s.%s.%s', $request->input('nvic'), $request->input('averagekm'), $request->input('actualkm')),
            Date::now()->addSeconds($this->config->get('services.glassguide.data_ttl')),
            fn () => $this->client->getKilometersAdjustment(
                $request->input('nvic'),
                (int) $request->input('averagekm'),
                (int) $request->input('actualkm')
            )
        );
    }

    private function valid(GlassGuidePageRequest $request): bool
    {
        return $request->filled('nvic')
            && $request->filled('averagekm')
            && $request->filled('actualkm');
    }
}
