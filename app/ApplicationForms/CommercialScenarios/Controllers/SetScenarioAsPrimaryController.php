<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Actions\SetScenarioAsPrimaryAction;
use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;

class SetScenarioAsPrimaryController
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
        SetScenarioAsPrimaryAction $setScenarioAsPrimaryAction,
    ) {
        return CommercialScenarioData::fromCommercialScenario(
            $setScenarioAsPrimaryAction($commercialScenario)
        );
    }
}
