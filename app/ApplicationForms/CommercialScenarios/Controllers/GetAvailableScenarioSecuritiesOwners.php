<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\Data\Responses\PersonData;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Nodifi\Support\PartTree\PartTree;

class GetAvailableScenarioSecuritiesOwners
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
    ) {
        $roleTree = PartTree::make($application);

        return [
            'businesses' => BusinessData::collection($roleTree->businesses()),
            'people' => PersonData::collection($roleTree->people()),
        ];
    }
}
