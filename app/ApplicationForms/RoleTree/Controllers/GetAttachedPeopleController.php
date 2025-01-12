<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Data\Responses\PersonData;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;

class GetAttachedPeopleController
{
    public function __invoke(Application $application)
    {
        return PersonData::collection(
            PartTree::make($application)->people()
        );
    }
}
