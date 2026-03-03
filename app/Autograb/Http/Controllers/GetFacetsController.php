<?php

declare(strict_types=1);

namespace App\Autograb\Http\Controllers;

use App\Autograb\Autograb;
use App\Autograb\Data\FacetItemData;
use App\Autograb\Enums\Facet;
use App\Autograb\Http\Requests\AutograbFacetsRequest;

final class GetFacetsController
{
    public function __invoke(AutograbFacetsRequest $request, Autograb $autograb)
    {
        $facets = collect($autograb->facets()->get(
            facet: $request->facet()->value,
            region: $request->validated('region', 'au'),
            make: $request->validated('make'),
            model: $request->validated('model'),
            badge: $request->validated('badge'),
            series: $request->validated('series'),
            year: $request->validated('year'),
            transmission: $request->validated('transmission'),
            body: $request->validated('body'),
            bodyStyle: $request->validated('body_style'),
            fuel: $request->validated('fuel'),
            engine: $request->validated('engine'),
            wheelbase: $request->validated('wheelbase'),
        ));

        if ($request->facet() === Facet::Year) {
            return $facets
                ->sortByDesc(fn (FacetItemData $data) => $data->value)
                ->values()
                ->all();
        }

        return $facets->all();
    }
}
