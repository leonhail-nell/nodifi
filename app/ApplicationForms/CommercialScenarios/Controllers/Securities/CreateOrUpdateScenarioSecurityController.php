<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers\Securities;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioSecurityData;
use App\ApplicationForms\CommercialScenarios\Requests\Securities\CreateOrUpdateScenarioSecurityRequest;
use App\Models\Application\Application;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioSecurity;

class CreateOrUpdateScenarioSecurityController
{
    public function __invoke(
        CreateOrUpdateScenarioSecurityRequest $request,
        Application $application,
        CommercialScenario $commercialScenario,
        ?CommercialScenarioSecurity $commercialScenarioSecurity,
    ): CommercialScenarioSecurityData {
        $commercialScenarioSecurity = $commercialScenario->commercialScenarioSecurities()->updateOrCreate(
            ['id' => $commercialScenarioSecurity?->id],
            [
                'key' => $commercialScenarioSecurity?->key ?: '',
                'description' => $request->description,
                'comments' => $request->comments ?: '',
            ]
        );

        $commercialScenarioSecurity->businesses()->sync($request->collect('businesses'));
        $commercialScenarioSecurity->people()->sync($request->collect('people'));

        return CommercialScenarioSecurityData::fromCommercialScenarioSecurity($commercialScenarioSecurity);
    }
}
