<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Nodifi\Support\PartTree\PartTree;

class GetAvailableBusinessesForScenarioEntity
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
    ) {
        $roleTree = PartTree::make($application);

        $businessesAlreadyUsed = $commercialScenario
            ->commercialScenarioEntities
            ->map->business;

        $businesses = $application
            ->businesses
            ->reject(fn (Business $business) => $businessesAlreadyUsed->contains($business))
            ->filter(fn (Business $business) => $roleTree->has($business))
            ->sortBy(fn (Business $business) => $business->name)
            ->values();

        return BusinessData::collection($businesses);
    }
}
