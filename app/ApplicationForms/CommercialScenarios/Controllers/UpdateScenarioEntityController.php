<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioEntityData;
use App\ApplicationForms\CommercialScenarios\Requests\UpdateScenarioEntityRequest;
use App\ApplicationForms\Data\Models\UpdateCommercialScenarioEntityData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class UpdateScenarioEntityController
{
    #[Operation('Update Commercial Scenario Entity')]
    #[Tag(ApiGroup::ApplicationFormsCommercialScenarios->value)]
    #[Request(UpdateScenarioEntityRequest::class)]
    #[Response(CommercialScenarioEntityData::class)]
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
