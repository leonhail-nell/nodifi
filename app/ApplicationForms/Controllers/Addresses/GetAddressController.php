<?php

declare(strict_types=1);

namespace App\ApplicationForms\Controllers\Addresses;

use App\ApplicationForms\Data\Addresses\OccupancyData;
use App\Http\Controllers\Controller;
use App\Models\Application\Occupancy;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class GetAddressController extends Controller
{
    #[Operation('Get Address')]
    #[Tag('Application Steps')]
    #[Response(OccupancyData::class)]
    public function __invoke(Occupancy $occupancy)
    {
        $this->authorize('view', $occupancy->application);

        return OccupancyData::from($occupancy);
    }
}
