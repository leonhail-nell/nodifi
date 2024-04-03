<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\ApplicationForms\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetScenariosController
{
    #[Operation('Get Commercial Scenarios')]
    #[Tag(ApiGroup::CommercialScenarios->value)]
    #[Response(CommercialScenarioData::class, isCollection: true)]
    public function __invoke(Application $application)
    {
        return CommercialScenarioData::collection($application->commercialScenarios);
    }
}
