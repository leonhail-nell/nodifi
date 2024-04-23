<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\ApplicationForms\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetCommercialEntitiesController extends Controller
{
    #[Operation('Get Commercial Entities')]
    #[Tag(ApiGroup::Enquiry->value)]
    #[Response(BusinessData::class, isCollection: true)]
    public function __invoke(Application $application)
    {
        return BusinessData::collection(
            $application->businesses->reject->isPrimaryBusiness()->sortBy('registered_business_name')->values()
        );
    }
}
