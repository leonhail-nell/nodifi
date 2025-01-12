<?php

declare(strict_types=1);

namespace App\ApplicationForms\References\Controllers;

use App\ApplicationForms\References\Data\Responses\ReferenceData;
use App\Models\Application\Application;

class GetReferencesController
{
    public function __invoke(Application $application)
    {
        return ReferenceData::collection($application
            ->references
        );
    }
}
