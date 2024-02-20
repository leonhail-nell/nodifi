<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\GlassGuide;

use App\Actions\GlassGuide\GetAutoDetails;
use App\Actions\GlassGuide\GetAutoDetailsSpecification;
use App\Actions\GlassGuide\GetKilometersAdjustment;
use App\Actions\GlassGuide\GetManufacturers;
use App\Actions\GlassGuide\GetModels;
use App\Actions\GlassGuide\GetVariants;
use App\Actions\GlassGuide\GetYears;
use App\Http\Requests\Pages\GlassGuidePageRequest;

class GlassGuideController
{
    public function years(
        GetYears $getYears,
    ) {
        return $getYears();
    }

    public function manufacturers(
        GlassGuidePageRequest $request,
        GetManufacturers $getManufacturers,
    ) {
        return $getManufacturers($request);
    }

    public function models(
        GlassGuidePageRequest $request,
        GetModels $getModels,
    ) {
        return $getModels($request);
    }

    public function variants(
        GlassGuidePageRequest $request,
        GetVariants $getVariants,
    ) {
        return $getVariants($request);
    }

    public function autoDetails(
        GlassGuidePageRequest $request,
        GetAutoDetails $getAutoDetails,
    ) {
        return $getAutoDetails($request);
    }

    public function vehicleSpecification(
        GlassGuidePageRequest $request,
        GetAutoDetailsSpecification $getAutoDetailsSpecification,
    ) {
        return $getAutoDetailsSpecification($request);
    }

    public function kilometerAdjustment(
        GlassGuidePageRequest $request,
        GetKilometersAdjustment $getKilometersAdjustment,
    ) {
        return $getKilometersAdjustment($request);
    }
}
