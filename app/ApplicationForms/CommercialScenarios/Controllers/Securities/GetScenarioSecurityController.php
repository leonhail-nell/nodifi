<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers\Securities;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioSecurityData;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioSecurity;

class GetScenarioSecurityController
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
        CommercialScenarioSecurity $commercialScenarioSecurity,
    ): CommercialScenarioSecurityData {
        return CommercialScenarioSecurityData::fromCommercialScenarioSecurity($commercialScenarioSecurity);
    }
}
