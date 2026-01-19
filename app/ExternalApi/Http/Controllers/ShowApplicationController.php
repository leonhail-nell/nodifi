<?php

declare(strict_types=1);

namespace App\ExternalApi\Http\Controllers;

use App\ExternalApi\Http\Requests\Applications\ShowApplicationRequest;
use App\ExternalApi\Http\Resources\ApplicationResource;
use App\Models\Application\Application;

class ShowApplicationController extends Controller
{
    public function __invoke(
        ShowApplicationRequest $request,
        Application $application,
    ) {
        return ApplicationResource::make($application->load([
            'owner',
            'group',
            'loan.actualLender',
            'calculation',
            'purchases',
            'creditOfficer',
        ]));
    }
}
