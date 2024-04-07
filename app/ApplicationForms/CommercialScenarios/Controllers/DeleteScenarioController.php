<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response;

class DeleteScenarioController
{
    #[Operation('Delete Commercial Scenario')]
    #[Tag(ApiGroup::CommercialScenarios->value)]
    #[OpenApiResponse(status: Response::HTTP_NO_CONTENT)]
    public function __invoke(
        Application $application,
        CommercialScenario $commercialScenario,
    ) {
        $commercialScenario->commercialScenarioEntities()->delete();
        $commercialScenario->delete();

        return response()->noContent();
    }
}
