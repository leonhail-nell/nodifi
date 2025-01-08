<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioEntityData;
use App\ApplicationForms\CommercialScenarios\Requests\UpdateScenarioEntityRequest;
use App\ApplicationForms\Data\Models\UpdateCommercialScenarioEntityData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CreateScenarioEntityController
{
    #[Operation('Create Commercial Scenario Entity')]
    #[Tag(ApiGroup::ApplicationFormsCommercialScenarios->value)]
    #[Request(UpdateScenarioEntityRequest::class)]
    #[Response(CommercialScenarioEntityData::class)]
    public function __invoke(
        UpdateScenarioEntityRequest $request,
        Application $application,
        CommercialScenario $commercialScenario,
    ) {
        /** @var \App\Models\Application\CommercialScenarioEntity $entity */
        $entity = $commercialScenario
            ->commercialScenarioEntities()
            ->forceCreate(UpdateCommercialScenarioEntityData::from($request)->toArray());

        throw_unless($entity);

        $request->saveSecurities($commercialScenario, $entity);

        $request->saveFacilities($entity);

        return CommercialScenarioEntityData::from($entity->refresh());
    }
}
