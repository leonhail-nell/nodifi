<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use Illuminate\Http\Response;

class GetPrimaryScenarioController
{
    public function __invoke(
        Application $application,
    ) {
        abort_unless((bool) $application->primaryCommercialScenario, Response::HTTP_NOT_FOUND, 'Primary scenario not found.');

        /**
         * @var CommercialScenario $primaryCommercialScenario
         */
        $primaryCommercialScenario = $application->primaryCommercialScenario;

        return CommercialScenarioData::fromCommercialScenario($primaryCommercialScenario);
    }
}
