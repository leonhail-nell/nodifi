<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioEntityData;
use App\ApplicationForms\CommercialScenarios\Requests\UpdateScenarioEntityRequest;
use App\ApplicationForms\Data\Models\UpdateCommercialScenarioEntityData;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;

class UpdateScenarioEntityController
{
    public function __invoke(
        UpdateScenarioEntityRequest $request,
        Application $application,
        CommercialScenario $commercialScenario,
        CommercialScenarioEntity $commercialScenarioEntity,
    ) {
        $commercialScenarioEntity
            ->forceFill(UpdateCommercialScenarioEntityData::from($request)->toArray())
            ->save();

        $request->saveSecurities($commercialScenario, $commercialScenarioEntity);

        $request->saveFacilities($commercialScenarioEntity);

        return CommercialScenarioEntityData::from($commercialScenarioEntity);
    }
}
