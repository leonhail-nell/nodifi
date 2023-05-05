<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\GlassGuide\GetAutoDetailKilometersAdjustment;
use App\Actions\GlassGuide\GetAutoDetails;
use App\Actions\GlassGuide\GetAutoDetailSpecification;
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
        GetAutoDetailKilometersAdjustment $getKilometersAdjustment,
        GetAutoDetailSpecification $getAutoDetailsSpecification,
    ) {
        return Inertia::render('GlassGuidePage', [
            'years' => $getYears(),
            'manufacturers' => Inertia::lazy(fn () => $getManufacturers($request)),
            'models' => Inertia::lazy(fn () => $getModels($request)),
            'variants' => Inertia::lazy(fn () => $getVariants($request)),
            'autoDetails' => Inertia::lazy(fn () => $getAutoDetails($request)),
            'kmAdjustment' => Inertia::lazy(fn () => $getKilometersAdjustment($request)),
            'vehicleSpecification' => Inertia::lazy(fn () => $getAutoDetailsSpecification($request)),
        ]);
    }
}
