<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;
use App\Nodifi\Support\PartTree\PartTree;

class GetAvailableScorecardsController
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
    ) {
        $scorecards = Calculator::with([
            'businesses.addresses',
            'businesses.kind',
        ])
            ->financialScorecards()
            ->forApplication($application)
            ->forBusinesses(...PartTree::make($application)->businesses())
            ->get()
            ->filter(fn ($scorecard) => $scorecard->isForBusiness()
                && $scorecard->businesses->filter->isInPartTree()->isNotEmpty()
            );

        return BusinessData::collection($scorecards->pluck('businesses')->flatten(1));
    }
}
