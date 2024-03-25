<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Data\Responses\BusinessAndFacilityDetailsData;
use App\ApplicationForms\Enums\ApiGroup;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetBusinessAndFacilityDetailsController
{
    #[Operation('Get Business and Facility Details')]
    #[Tag(ApiGroup::CreditPapers->value)]
    #[Response(BusinessAndFacilityDetailsData::class)]
    public function __invoke(Application $application)
    {
        return BusinessAndFacilityDetailsData::from($application);
    }
}
