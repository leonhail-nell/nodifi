<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioEntityData;
use App\ApplicationForms\CommercialScenarios\Requests\CreateScenarioEntityRequest;
use App\ApplicationForms\Data\Models\UpdateCommercialScenarioEntityData;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;

final readonly class CreateScenarioEntityController
{
    public function __invoke(
        CreateScenarioEntityRequest $request,
        Application $application,
        CommercialScenario $commercialScenario,
    ) {
        /** @var CommercialScenarioEntity $entity */
        $entity = $commercialScenario
            ->commercialScenarioEntities()
            ->forceCreate(
                UpdateCommercialScenarioEntityData::fromCreateScenarioEntityRequest($request)
                    ->toArray()
            );

        throw_unless($entity);

        return CommercialScenarioEntityData::fromCommercialScenarioEntity($entity->refresh());
    }
}
