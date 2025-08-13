<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Models\Application\Application;

class GetApplicantsController
{
    public function __invoke(
        Application $application,
    ) {
        $parts = $application->loan->childParts->filter->isPeople();

        if ($application->isCommercialIndividual()) {
            $parts = $parts->filter->isNotGuarantor();
        }

        return NodeData::collection($parts->values());
    }
}
