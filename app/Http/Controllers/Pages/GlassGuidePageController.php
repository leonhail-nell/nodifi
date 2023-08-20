<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\GlassGuide\GetAutoDetails;
use App\Actions\GlassGuide\GetAutoDetailsSpecification;
use App\Actions\GlassGuide\GetKilometersAdjustment;
use App\Actions\GlassGuide\GetManufacturers;
use App\Actions\GlassGuide\GetModels;
use App\Actions\GlassGuide\GetVariants;
use App\Actions\GlassGuide\GetYears;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use Inertia\Inertia;

class GlassGuidePageController
{
    public function __invoke(
        GlassGuidePageRequest $request,
        GetYears $getYears,
        GetManufacturers $getManufacturers,
        GetModels $getModels,
        GetVariants $getVariants,
        GetAutoDetails $getAutoDetails,
        GetKilometersAdjustment $getKilometersAdjustment,
        GetAutoDetailsSpecification $getAutoDetailsSpecification,
    ) {
        return Inertia::render('GlassGuidePage', [
            'years' => $getYears(),
            'manufacturers' => Inertia::lazy(fn () => $getManufacturers($request)),
            'models' => Inertia::lazy(fn () => $getModels($request)),
            'variants' => Inertia::lazy(fn () => $getVariants($request)),
            'autoDetails' => Inertia::lazy(fn () => $getAutoDetails($request)),
            'kilometersAdjustment' => Inertia::lazy(fn () => $getKilometersAdjustment($request)),
            'autoDetailsSpecification' => Inertia::lazy(fn () => $getAutoDetailsSpecification($request)),
        ]);
    }
}
