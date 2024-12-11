<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\PrintConfig\PrintConfigData;
use App\Models\Application\Application;

class GetPrintBusinessApplicationController
{
    public function __invoke(Application $application)
    {
        return PrintConfigData::fromApplication($application);
    }
}
