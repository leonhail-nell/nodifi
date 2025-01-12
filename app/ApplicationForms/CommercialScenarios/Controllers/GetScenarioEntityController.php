<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioEntityData;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;

class GetScenarioEntityController
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
        CommercialScenarioEntity $commercialScenarioEntity,
    ) {
        return CommercialScenarioEntityData::from($commercialScenarioEntity);
    }
}
