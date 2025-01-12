<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\Models\Application\Application;

class CreateScenarioController
{
    public function __invoke(Application $application)
    {
        return CommercialScenarioData::from($application
            ->commercialScenarios()
            ->create([
                'description' => '',
                'security_comments' => '',
                'proposed_credit_conditions' => '',
                'proposed_pricing' => '',
                'recommendations' => '',
            ])
            ->refresh()
        );
    }
}
