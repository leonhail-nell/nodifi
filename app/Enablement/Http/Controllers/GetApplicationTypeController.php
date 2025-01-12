<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\ApplicationTypeData;
use App\Models\Application\Application;

class GetApplicationTypeController
{
    public function __invoke(Application $application)
    {
        return ApplicationTypeData::fromApplication($application);
    }
}
