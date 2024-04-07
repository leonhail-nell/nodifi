<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioEntityData;
use App\ApplicationForms\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetScenarioEntityController
{
    #[Operation('Get Commercial Scenario Entity')]
    #[Tag(ApiGroup::CommercialScenarios->value)]
    #[Response(CommercialScenarioEntityData::class)]
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
        CommercialScenarioEntity $commercialScenarioEntity,
    ) {
        return CommercialScenarioEntityData::from($commercialScenarioEntity);
    }
}
