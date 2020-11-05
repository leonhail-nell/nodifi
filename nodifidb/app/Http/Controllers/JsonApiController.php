<?php

namespace App\Http\Controllers;

use Neomerx\JsonApi\Exceptions\JsonApiException;
use CloudCreativity\LaravelJsonApi\Http\Controllers\JsonApiController as JAC;
use CloudCreativity\LaravelJsonApi\Document\Error;
use CloudCreativity\LaravelJsonApi\Http\Requests\ValidatedRequest;
use App\Http\Helpers\RouteHelpers;
use App\Nodifi\ValidationEngine\ValidationEngine;
use CloudCreativity\LaravelJsonApi\Http\Requests\CreateResource;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;
use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Http\Requests\UpdateResource;

class JsonApiController extends JAC
{
    // --- HOOKS -------------------------------------------------------------------
    // https://laravel-json-api.readthedocs.io/en/latest/basics/controllers/

    // runs this before the fetching all resource records
    protected function searching($request)
    {
        // auto allow searching of resources, authenticate if applicable
        try {
            $this->authenticate(); return;
        }
        catch(\Illuminate\Auth\AuthenticationException $ex) {
            return Auth::guest();
        }
    }

    // runs this before the record is created
    protected function creating($request) {
        $this->canAccess($request);
        $this->runRequestValidations($request);
    }

    // runs this before the record is updated
    protected function updating($record, $request) {
        $this->canAccess($request, $record);
        $this->runRequestValidations($request);
    }

    // runs this before the record is deleted
    protected function deleting($record, $request) {
        $this->canAccess($request, $record);
        // $this->runRequestValidations($record);
    }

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

    // runs this after the record is updated
    protected function updated($record, $request) {
        $this->runValidations($record, $request);
    }

    // for fetching of specific record in a resource
    protected function reading($record, $request) {
        $this->canAccess($request, $record);
        $this->runValidations($record, $request);
    }

    // for fetching of a resource of a specific record
    protected function readingRelationship($record, $request) {
        $this->canAccess($request, $record);
        // $this->runValidations($record, $request); // removed this for now, not part of ticket FLEX1-1668. might encounter problems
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

    private function canAccess($request, $record = null)
    {
        if (RouteHelpers::isCLI()) {
            return true;
        }

        $resource = new RequestResource($request);

        $famResources = [
            'loans', 'people', 'businesses', 'references', 'purchases', 'addresses', 'occupancies',
            'incomes', 'expenses', 'assets', 'liabilities', 'boxes', 'parts'
        ];

        if ($resource->type() == 'applications')
        {
            if ($resource->requestMethod() == 'create')
            {
                // auto allow creation of application
                try {
                    $this->authenticate(); return;
                }
                catch(\Illuminate\Auth\AuthenticationException $ex) {
                    return Auth::guest();
                }
            }

            $application = $record;

            $this->authenticateApp($application);
        }
        else if (in_array($resource->type(), $famResources))
        {
            if ($resource->requestMethod() == 'create')
            {
                $application = $resource->relationships('application');

                if (empty($application)) {
                    abort(400, 'Must be related to an application.');
                } else {
                    list($applicationType, $id) = array_pop($application);
                    $application = Resources::getClass('applications')::find($id);
                }
            }
            else {
                $application = $record->application()->first();
            }

            $this->authenticateApp($application);
        }
        else {
            // need to authenticate if not fam resources
            $this->authenticate();
        }

        return true;
    }

    private function authenticateApp($application)
    {
        // if application DOESNT have BOTH creator and users.
        // it is a guest application. it and it's resources are publicly accessible
        if ($application->creator()->doesntExist() && $application->users()->doesntExist()) {
            return true;
        }

        $this->authenticate();

        $authUser = Auth::user();

        $isAppCreator = $application->creator()->first()->id == $authUser->id;
        $isAppUser = $application->users()->where('users.id', $authUser->id)->exists();

        if ($isAppCreator || $isAppUser || $authUser->hasRole('Admin')) {
            return true;
        } else {
            throw new AuthorizationException('Forbidden Access', 403);
        }
    }
}
