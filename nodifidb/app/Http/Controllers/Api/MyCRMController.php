<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\MyCRM\Application as ApplicationResource;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MyCRMController
{
    public function __invoke(Request $request, int $applicationId)
    {
        abort_if(
            is_null($request->user()),
            Response::HTTP_FORBIDDEN,
            'You do not have permission to access this resource.'
        );

        return ApplicationResource::make(
            Application::find($applicationId)
        );
    }
}
