<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\MyCrm\Application as ApplicationResource;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class MyCrmApplicationController
{
    public function index(Request $request)
    {
        abort_unless($request->headers->contains('Accept', 'application/schema+json'), Response::HTTP_NOT_FOUND);

        return response()
            ->json(Storage::disk('schemas')->get('mycrm/application.json'), Response::HTTP_OK, ['Content-Type' => 'application/schema+json']);
    }

    public function show(Request $request, Application $application)
    {
        $application->load(['purchases.kind.parent', 'loan', 'creditOfficer']);

        abort_if(
            is_null($application->loan),
            Response::HTTP_INTERNAL_SERVER_ERROR,
            'Application integrity check failed (Missing Loan)'
        );

        abort_unless(
            $application->accessible('read', $request->user()),
            Response::HTTP_FORBIDDEN,
            'You do not have permission to access this resource.'
        );

        return ApplicationResource::make($application);
    }
}
