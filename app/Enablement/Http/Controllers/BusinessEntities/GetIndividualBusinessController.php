<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers\BusinessEntities;

use App\Enablement\Data\Responses\IndividualBusinessData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\OpenApi\Attributes;

class GetIndividualBusinessController
{
    #[Attributes\Operation(
        name: 'Get Business Details',
        description: 'Retrieve data to display from an business entity node.'
    )]
    #[Attributes\Tag(ApiGroup::Enablement->value)]
    #[Attributes\Response(IndividualBusinessData::class)]
    public function __invoke(
        Application $application,
        Business $business,
    ): IndividualBusinessData {
        return IndividualBusinessData::fromBusiness($business);
    }
}
