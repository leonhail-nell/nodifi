<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Data\Responses\PersonData;
use App\Models\Application\Application;

class GetOrphanedPeopleController
{
    public function __invoke(
        Application $application,
    ) {
        return PersonData::collection($application
            ->people
            ->filter->isOrphan()
            ->values()
        );
    }
}
