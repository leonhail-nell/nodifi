<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\Responses\ApplicationData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;

class GetApplicationDetailsController
{
    #[Attributes\Operation(
        name: 'Get Application Details',
        description: 'Retrieve data to display application details.'
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(ApplicationData::class)]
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
