<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Enablement\Data\ApplicationTypeData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes;

class GetApplicationTypeController
{
    #[Attributes\Operation(
        name: 'Get Change Application Type',
        description: 'Retrieve data to display the "Change Application Type" form.'
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(ApplicationTypeData::class)]
    public function __invoke(Application $application)
    {
        return ApplicationTypeData::fromApplication($application);
    }
}
