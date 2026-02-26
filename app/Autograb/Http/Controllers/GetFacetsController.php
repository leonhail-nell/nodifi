<?php

declare(strict_types=1);

namespace App\Autograb\Http\Controllers;

use App\Autograb\Autograb;
use App\Autograb\Http\Requests\AutograbFacetsRequest;

final class GetFacetsController
{
    public function __invoke(AutograbFacetsRequest $request, Autograb $autograb)
    {
        return $autograb->facets()->get(
            facet: $request->validated('facet'),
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
        );
    }
}
