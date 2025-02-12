<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers\Securities;

use App\ApplicationForms\CommercialScenarios\Actions\RekeyCommercialScenario;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioSecurity;
use Illuminate\Http\Response;

class DeleteScenarioSecurityController
{
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
        CommercialScenarioSecurity $commercialScenarioSecurity,
        RekeyCommercialScenario $rekeyCommercialScenario,
    ): Response {
        $commercialScenarioSecurity->delete();

        $rekeyCommercialScenario($commercialScenario);

        return response()->noContent();
    }
}
