<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Actions\DuplicateCommercialScenario;
use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;

class DuplicateScenarioController
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
        DuplicateCommercialScenario $duplicate,
    ) {
        return CommercialScenarioData::from($duplicate($commercialScenario));
    }
}
