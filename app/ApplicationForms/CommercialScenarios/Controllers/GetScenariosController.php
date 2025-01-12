<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\ApplicationForms\CommercialScenarios\Requests\GetScenariosRequest;
use App\Models\Application\Application;

class GetScenariosController
{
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
