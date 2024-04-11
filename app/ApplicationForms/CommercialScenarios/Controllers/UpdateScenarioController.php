<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\ApplicationForms\CommercialScenarios\Requests\UpdateScenarioRequest;
use App\ApplicationForms\Data\Models\UpdateCommercialScenarioData;
use App\ApplicationForms\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class UpdateScenarioController
{
    #[Operation('Update Commercial Scenario')]
    #[Tag(ApiGroup::CommercialScenarios->value)]
    #[Request(UpdateScenarioRequest::class)]
    #[Response(CommercialScenarioData::class)]
    public function __invoke(
        UpdateScenarioRequest $request,
        Application $application,
        CommercialScenario $commercialScenario,
    ) {
        if ($request->has('debtServicingBusinesses')) {
            $commercialScenario->businesses()->sync(
                $request->input('debtServicingBusinesses', [])
            );
        }

        return CommercialScenarioData::from(
            tap($commercialScenario)->update(
                UpdateCommercialScenarioData::from($request)->toArray()
            )
        );
    }
}
