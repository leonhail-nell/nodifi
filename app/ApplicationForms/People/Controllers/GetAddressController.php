<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\OccupancyData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetAddressController extends Controller
{
    #[Operation('Get Address')]
    #[Tag('Application Steps')]
    #[Response(OccupancyData::class)]
    public function __invoke(Application $application, Occupancy $occupancy)
    {
        $this->authorize('view', $application);

        return OccupancyData::from($occupancy);
    }
}
