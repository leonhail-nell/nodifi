<?php

declare(strict_types=1);

namespace App\OpenApi\Writers;

use Illuminate\Support\Collection;

class TagsWriter
{
    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\OpenApi\Data\RouteData>  $routes
     */
    public function __invoke(Collection $routes): array
    {
        return $routes
            ->filter(fn ($routes) => $routes->tag)
            ->groupBy(fn ($routes) => $routes->tag->name)
            ->map->first()
            ->map(fn ($routes) => [
                'name' => $routes->tag->name,
                'description' => $routes->tag->description,
            ])
            ->values()
            ->toArray();
    }
}
