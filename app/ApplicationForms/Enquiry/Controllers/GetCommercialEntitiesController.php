<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Controllers;

use App\ApplicationForms\Enquiry\Data\Responses\CommercialEntityData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetCommercialEntitiesController extends Controller
{
    #[Operation('Get Commercial Entities')]
    #[Tag('Application Steps')]
    #[Response(CommercialEntityData::class, isCollection: true)]
    public function __invoke(Application $application)
    {
        $this->authorize('view', $application);

        return CommercialEntityData::collection($application->businesses);
    }
}
