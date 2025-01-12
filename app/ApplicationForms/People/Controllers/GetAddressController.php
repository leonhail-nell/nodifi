<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\OccupancyData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Occupancy;

class GetAddressController extends Controller
{
    public function __invoke(Application $application, Occupancy $occupancy)
    {
        return OccupancyData::from($occupancy);
    }
}
