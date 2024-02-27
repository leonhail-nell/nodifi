<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\OccupancyData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetAddressesController extends Controller
{
    #[Operation('Get Addresses for Application')]
    #[Tag('Application Steps')]
    #[Response(OccupancyData::class, isCollection: true)]
    public function __invoke(Application $application)
    {
        $this->authorize('view', $application);

        return OccupancyData::collection($application->occupancies);
    }
}
