<?php

declare(strict_types=1);

namespace App\ApplicationForms\Businesses\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Enums\ApiGroup;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetBusinessController
{
    #[Operation('Get Business')]
    #[Tag(ApiGroup::ApplicationFormsBusinesses->value)]
    #[Response(BusinessData::class)]
    public function __invoke(
        Application $application,
        Business $business,
    ) {
        return BusinessData::fromBusiness($business);
    }
}
