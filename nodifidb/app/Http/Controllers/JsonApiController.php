<?php

namespace App\Http\Controllers;

use Neomerx\JsonApi\Exceptions\JsonApiException;
use CloudCreativity\LaravelJsonApi\Http\Controllers\JsonApiController as JAC;
use CloudCreativity\LaravelJsonApi\Document\Error;
use CloudCreativity\LaravelJsonApi\Http\Requests\ValidatedRequest;
use App\Http\Helpers\RouteHelpers;
use App\Nodifi\ValidationEngine\ValidationEngine;
use App\Events\Application\Created;
use App\Events\Application\Submitted;

class JsonApiController extends JAC
{
    public function __construct()
    {
        if (!RouteHelpers::isCLI()) {
            $this->authenticate();
        }

    }

    // --- HOOKS -------------------------------------------------------------------
    // https://laravel-json-api.readthedocs.io/en/latest/basics/controllers/

    // runs this before the record is created
    protected function creating($request) {
        $this->runRequestValidations($request);
    }

    // runs this before the record is updated
    protected function updating($record, $request) {
        $this->runRequestValidations($request);
    }

    // runs this before the record is deleted
    // protected function deleting($record, $request) {
    //     $this->runRequestValidations($record);
    // }

    private function runRequestValidations($request)
    {
        $error = ValidationEngine::validateRequest($request);

        if (is_null($error)) return;

        list($title, $detail) = $error;
        $error = Error::create([
            'title' => "$title Failed",
            'detail' => $detail,
            'status' => '422',
        ]);

        throw new JsonApiException($error, 422);
    }

    // runs this after the record is created
    protected function created($record, $request) {
        $this->runValidations($record, $request);
    }

    // runs this before the record is updated
    protected function updated($record, $request) {
        $this->runValidations($record, $request);
    }

    // for fetching of specific resource
    protected function reading($record, $request) {
        $this->runValidations($record, $request);
    }

    private function runValidations($record, ValidatedRequest $request)
    {
        $validate = config('models.validate');
        $resource = $request->getResourceType();

        $allowedResources = ValidationEngine::getValidatableResources();

        if (!isset($validate) || !in_array($resource, $allowedResources)) return;

        // run non-strict rules

        // # if resource is not applications, get the related application instance
        if ($resource == 'applications') {
            $application = $record;
        }
        else {
            $application = $record->application()->first();

            // check if record has related application
            if (is_null($application)) abort(400, "Resource does not contain required application relationship. Cannot validate.");
        }


        if ($validate == 'app') {
            ValidationEngine::validateApplication($application);
        }
        else if ($validate == 'this') {
            ValidationEngine::validateResource($application, $resource, $record->id);
        }
    }
}
