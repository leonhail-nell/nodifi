<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\MyCrm\Application as ApplicationResource;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MyCrmApplicationController
{
    public function __invoke(Request $request, Application $application)
    {
        $application->load(['purchases.kind.parent', 'loan', 'creditOfficer']);

        abort_if(
            is_null($application->loan),
            Response::HTTP_INTERNAL_SERVER_ERROR,
            'Application integrity check failed.'
        );

        abort_if(
            is_null($request->user()),
            Response::HTTP_FORBIDDEN,
            'You do not have permission to access this resource.'
        );

        abort_unless(
            $application->accessible('read', $request->user()),
            Response::HTTP_FORBIDDEN,
            'You do not have permission to access this resource.'
        );

        return ApplicationResource::make($application);
    }
}
