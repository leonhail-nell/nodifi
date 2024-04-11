<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Models\Application\CommercialScenario;

class GetAvailableScorecardsController
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
    ) {
        $scorecards = Calculator::with([
            'business.addresses',
            'business.kind',
        ])
            ->financialScorecards()
            ->forApplication($application)
            ->forBusinesses(...$commercialScenario->businesses)
            ->get()
            ->filter(fn ($scorecard) => $scorecard->isForBusiness()
                && $scorecard->business->isInPartTree()
            );

        return BusinessData::collection($scorecards->pluck('business'));
    }
}
