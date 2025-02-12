<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Actions\RekeyCommercialScenario;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;

class DeleteScenarioEntityController
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
        CommercialScenarioEntity $commercialScenarioEntity,
        RekeyCommercialScenario $rekeyCommercialScenario,
    ) {
        $commercialScenarioEntity->commercialScenarioFacilities()->delete();
        $commercialScenarioEntity->delete();

        $rekeyCommercialScenario($commercialScenario);

        return response()->noContent();
    }
}
