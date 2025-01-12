<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\ApplicationData;
use App\Models\Application\Application;

class GetApplicationDetailsController
{
    public function __invoke(
        Application $application,
    ): ApplicationData {
        abort_unless(
            $application->applicant_type?->isPerson() ?: false,
            400,
            'Only individual applications can view this resource.'
        );

        return ApplicationData::fromApplication($application);
    }
}
