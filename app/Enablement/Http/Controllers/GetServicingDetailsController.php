<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\ServicingDetailsData;
use App\Models\Application\Application;

class GetServicingDetailsController
{
    public function __invoke(
        Application $application,
    ): ServicingDetailsData {
        return ServicingDetailsData::fromApplication(
            $application
        );
    }
}
