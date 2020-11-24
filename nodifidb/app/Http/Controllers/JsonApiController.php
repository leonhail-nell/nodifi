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
use CloudCreativity\LaravelJsonApi\Http\Requests\CreateResource;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;
use App\Http\Helpers\JsonApi\RequestResource;
use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Http\Requests\UpdateResource;

class JsonApiController extends JAC
{
    const NON_REFERENCE_FAM_RESOURCES = [
        'loans', 'people', 'businesses', 'references', 'purchases', 'addresses', 'occupancies',
            'incomes', 'expenses', 'assets', 'liabilities', 'boxes', 'parts'
    ];

    const FLEX_RESOURCES = [
        'blocks', 'components', 'flows', 'flow-statuses', 'layouts', 'settings',
        'spaces', 'steps', 'step-statuses', 'subscriptions'
    ];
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
        $accessible = true;

        if (RouteHelpers::isCLI()) {
            return $accessible;
        }

        $resource = new RequestResource($request);

        $isApplicationResource = $resource->type() == 'applications';

        if ($isApplicationResource || in_array($resource->type(), self::NON_REFERENCE_FAM_RESOURCES))
        {
            if ($resource->resourceMethod() == 'create')
            {
                if ($isApplicationResource)
                {
                    // auto allow creation of application
                    try {
                        $this->authenticate(); return;
                    }
                    catch(\Illuminate\Auth\AuthenticationException $ex) {
                        return Auth::guest();
                    }
                }
                else {
                    $application = $resource->relationships('application');

                    if (empty($application)) {
                        abort(400, 'Must be related to an application.');
                    } else {
                        list($applicationType, $id) = array_pop($application);
                        $application = Resources::getClass($applicationType)::find($id);
                    }
                }
            }
            else {
                $application = $isApplicationResource ? $record : $record->application()->first();
            }

            if ($application && $application->users()->exists()) {
                $this->authenticateApp($application);
            }
        }
        // ALLOW PUBLIC ACCESS for FLEX RESOURCES
        else if (in_array($resource->type(), self::FLEX_RESOURCES)) {
            return Auth::guest();
        }
        else {
            // need to authenticate if not fam resources
            $this->authenticate();
        }

        return $accessible;
    }

    private function authenticateApp($application = null)
    {
        $this->authenticate();

        if (is_null($application)) return;

        $authUser = Auth::user();

        $isCreator = $application->creator()->first()->id == $authUser->id;
        $isAppUser = $application->users()->where('users.id', $authUser->id)->exists();

        if ($isCreator || $isAppUser || $authUser->hasRole(['admin', 'tenant-manager'])) {
            return true;
        } else {
            throw new AuthorizationException('Forbidden Access', 403);
        }
    }
}
