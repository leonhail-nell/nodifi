<?php

declare(strict_types=1);

namespace App\Autograb\Resources;

use App\Autograb\Data\FacetItemData;
use App\Autograb\Requests\GetFacetsRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use Saloon\Http\BaseResource;

class Facets extends BaseResource
{
    /** @return FacetItemData[] */
    public function get(
        string $facet,
        string $region = 'au',
        ?string $make = null,
        ?string $model = null,
        ?string $badge = null,
        ?string $series = null,
        ?string $year = null,
        ?string $transmission = null,
        ?string $body = null,
        ?string $bodyStyle = null,
        ?string $fuel = null,
        ?string $engine = null,
        ?string $wheelbase = null,
    ): array {
        $params = compact(
            'facet', 'region', 'make', 'model', 'badge', 'series',
            'year', 'transmission', 'body', 'bodyStyle', 'fuel', 'engine', 'wheelbase',
        );

        $cacheKey = sprintf('autograb:facets:%s', md5(serialize($params)));
        $ttl = (int) config('services.autograb.data_ttl', 2592000);

        return Cache::remember($cacheKey, Date::now()->addSeconds($ttl), function () use ($facet, $params) {
            $response = $this->connector->send(new GetFacetsRequest(...$params));

            return array_map(
                fn (array $item) => FacetItemData::from($item),
                $response->json($facet) ?? [],
            );
        });
    }
}
