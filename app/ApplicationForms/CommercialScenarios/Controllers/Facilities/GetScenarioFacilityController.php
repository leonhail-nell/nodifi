<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers\Facilities;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioFacilityData;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\Models\Application\CommercialScenarioFacility;

class GetScenarioFacilityController
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
        CommercialScenarioEntity $commercialScenarioEntity,
        CommercialScenarioFacility $commercialScenarioFacility,
    ) {
        return CommercialScenarioFacilityData::fromFacility($commercialScenarioFacility);
    }
}
