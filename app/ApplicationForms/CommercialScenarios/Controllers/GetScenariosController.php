<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\ApplicationForms\CommercialScenarios\Requests\GetScenariosRequest;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetScenariosController
{
    #[Operation('Get Commercial Scenarios')]
    #[Tag(ApiGroup::ApplicationFormsCommercialScenarios->value)]
    #[Request(GetScenariosRequest::class)]
    #[Response(CommercialScenarioData::class, isCollection: true, isPaginated: true)]
    public function __invoke(GetScenariosRequest $request, Application $application)
    {
        $perPage = $request->get('per_page') ? $request->rowsPerPage() : $application->commercialScenarios()->count();

        return CommercialScenarioData::collection(
            $application->commercialScenarios()
                ->orderBy('created_at', 'desc')
                ->paginate(
                    perPage: $perPage,
                    page: $request->page()
                )
        );
    }
}
