<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Data\Responses\CommercialScenarioData;
use App\ApplicationForms\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;
use Illuminate\Http\Response;

class CreateScenarioController
{
    #[Operation('Create Commercial Scenario')]
    #[Tag(ApiGroup::CommercialScenarios->value)]
    #[OpenApiResponse(CommercialScenarioData::class, status: Response::HTTP_CREATED)]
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
