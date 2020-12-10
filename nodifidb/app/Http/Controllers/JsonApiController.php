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
    const FAM_RESOURCES = [
        'loans', 'people', 'businesses', 'references', 'purchases', 'addresses', 'occupancies',
            'incomes', 'expenses', 'assets', 'liabilities', 'boxes', 'parts'
    ];


    // runs this before the record is created
    protected function creating($request) {
        $this->validateFamRelationship($request);
        $this->runRequestValidations($request);
    }

    // runs this before the record is updated
    protected function updating($record, $request) {
        $this->validateFamRelationship($request);
        $this->runRequestValidations($request);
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

    private function validateFamRelationship($request)
    {
        $requestResource = new RequestResource($request);

        /**
         * note:
         * * Maybe it'll be better to mark the resource as FAM in the model itself
         */
        if (!in_array($requestResource->type(), self::FAM_RESOURCES)) return;

        $relationships = $requestResource->relationships();

        $appId = $this->checkApplicationRelation($relationships, $requestResource);

        foreach($relationships as $relationship => $data)
        {
            foreach($data as $record)
            {
                list($type, $id) = $record;

                $resource = Resources::getClass($type)::find($id);

                /**
                 * note:
                 * * A resource can only be related IF:
                 *
                 * * 1. It doesn't have an application related to it yet
                 * * 2. It's related to the SAME application that the primary record is related to
                 */

                $resourceApp = $resource->application();
                if ($resourceApp->exists() && $resourceApp->first()->id !== $appId) {
                    abort(403, "Forbidden Access: Cannot relate $type with id $id. Related to different application.");
                }
            }
        }
    }

    public function checkApplicationRelation(&$relationships, $requestResource)
    {
        switch ($requestResource->requestMethod())
        {
            case 'create':
                if (!isset($relationships['application'])) {
                    abort(400, "Cannot create resource without application.");
                }
            break;

            case 'update':
                return $requestResource->id();
            break;

            default:
                # code...
                break;
        }

        $user = config('auth.user');

        list($type, $id) = array_pop($relationships['application']);
        unset($relationships['application']);

        $resource = Resources::getClass($type)::find($id);

        $isNotGuestApp = $resource->users()->exists();

        if ($user)
        {
            $isAdminOrManager = $user->hasRoles(['1-1', '2-2']);

            /**
             * note:
             * * if user is admin or manager, he *owns every app
             */
            $isNotMyApp = $isAdminOrManager ? false : $resource->users()->where('id', $user->id)->doesntExist();
        }
        else {
            /**
             * note:
             * * If user is guest, he doesn't own any applications
             */
            $isNotMyApp = true;
        }

        /**
         * note:
         * * Can only relate an application if it's a guest app or the user is related to it or the user has admin/manager role
         */

        if ($isNotGuestApp && $isNotMyApp) {
            abort(403, "Forbidden Access: Cannot relate $type with id $id.");
        }

        return $resource->id;
    }
}
