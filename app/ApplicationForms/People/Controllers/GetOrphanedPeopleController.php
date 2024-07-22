<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\Data\Responses\PersonData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response as OpenApiResponse;
use App\OpenApi\Attributes\Tag;

class GetOrphanedPeopleController
{
    #[Operation('Get Orphaned People')]
    #[Tag(ApiGroup::ApplicationFormsPeople->value)]
    #[OpenApiResponse(PersonData::class)]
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
