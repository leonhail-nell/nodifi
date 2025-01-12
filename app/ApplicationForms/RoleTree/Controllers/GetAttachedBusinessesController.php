<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;

class GetAttachedBusinessesController
{
    public function __invoke(Application $application)
    {
        return BusinessData::collection(
            PartTree::make($application)->businesses()
        );
    }
}
