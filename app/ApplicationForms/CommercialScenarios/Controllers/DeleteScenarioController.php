<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;

class DeleteScenarioController
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
    ) {
        $commercialScenario->commercialScenarioEntities()->delete();
        $commercialScenario->delete();

        return response()->noContent();
    }
}
