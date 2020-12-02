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
    // private $readingRelationship = [];

    // const NON_REFERENCE_FAM_RESOURCES = [
    //     'loans', 'people', 'businesses', 'references', 'purchases', 'addresses', 'occupancies',
    //         'incomes', 'expenses', 'assets', 'liabilities', 'boxes', 'parts'
    // ];

    // const FLEX_RESOURCES = [
    //     'blocks', 'components', 'flows', 'flow-statuses', 'layouts', 'settings',
    //     'spaces', 'steps', 'step-statuses', 'subscriptions'
    // ];
    // --- HOOKS -------------------------------------------------------------------
    // https://laravel-json-api.readthedocs.io/en/latest/basics/controllers/

    // runs this before the fetching all resource records
    protected function searching($request)
    {
        // $resource = new RequestResource($request);

        // if ($this->hasRoleSpecificAccess($resource->type())) {
        //     $this->checkRoleSpecificAccess($resource->type());
        // }
        // else {
        //     // auto allow searching of resources, authenticate if applicable
        //     try {
        //         $this->authenticate(); return;
        //     }
        //     catch(\Illuminate\Auth\AuthenticationException $ex) {
        //         return Auth::guest();
        //     }
        // }

    }

    // runs this before the record is created
    protected function creating($request) {
        // $this->canAccess($request);
        $this->runRequestValidations($request);
    }

    // runs this before the record is updated
    protected function updating($record, $request) {
        // $this->canAccess($request, $record);
        $this->runRequestValidations($request);
    }

    // runs this before the record is deleted
    protected function deleting($record, $request) {
        // $this->canAccess($request, $record);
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
        // $this->canAccess($request, $record);
        $this->runValidations($record, $request);
    }

    // for fetching of a resource of a specific record
    // protected function readingRelationship($record, $request)
    // {
    //     $resource = new RequestResource($request);
    //     $this->readingRelationship = [
    //         'type' => $resource->type(),
    //         'id' => $resource->id(),
    //     ];

    //     $this->canAccess($request, $record);
    //     // $this->runValidations($record, $request); // removed this for now, not part of ticket FLEX1-1668. might encounter problems
    // }

    // protected function readingUsers($record, $request)
    // {
    //     $whitelist = ['applications'];

    //     if (in_array($this->readingRelationship['type'], $whitelist)) return;
    //     else
    //     {
    //         $this->authenticate();

    //         $readingType = $this->readingRelationship['type'];
    //         $readingId = $this->readingRelationship['id'];

    //         switch ($readingType)
    //         {
    //             case 'groups':
    //                 $authUser = Auth::user();

    //                 $group = Resources::getClass('groups')::find($readingId);
    //                 $groupUser = $group->users()->where('user_id', $authUser->id);

    //                 if (!$authUser->hasRole('admin') && $groupUser->doesntExist()) {
    //                     throw new AuthorizationException('Forbidden Access', 403);
    //                 }

    //                 break;

    //             default: break;
    //         }
    //     }
    // }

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

    // private function canAccess($request, $record = null)
    // {
    //     if (RouteHelpers::isCLI()) return;

    //     $resource = new RequestResource($request);

    //     $isApplicationResource = $resource->type() == 'applications';

    //     if ($isApplicationResource)
    //     {
    //         if ($resource->requestMethod() == 'create')
    //         {
    //             // auto allow creation of application
    //             try {
    //                 $this->authenticate(); return;
    //             }
    //             catch(\Illuminate\Auth\AuthenticationException $ex) {
    //                 return Auth::guest();
    //             }
    //         }

    //         $application = $record;

    //         $this->authenticateApp($application);
    //     }
    //     else if (in_array($resource->type(), self::NON_REFERENCE_FAM_RESOURCES))
    //     {
    //         if ($resource->requestMethod() == 'create')
    //         {
    //             $application = $resource->relationships('application');

    //             if (empty($application)) {
    //                 abort(400, 'Must be related to an application.');
    //             } else {
    //                 list($applicationType, $id) = array_pop($application);
    //                 $application = Resources::getClass('applications')::find($id);
    //             }
    //         }
    //         else {
    //             $application = $record->application()->first();
    //         }

    //         $this->authenticateApp($application);
    //     }
    //     // ALLOW PUBLIC ACCESS for FLEX RESOURCES
    //     else if (in_array($resource->type(), self::FLEX_RESOURCES)) {
    //         return Auth::guest();
    //     }
    //     // DEFAULT: Check for Resource Role Specific Access
    //     else {
    //         $this->checkRoleSpecificAccess($resource->type());
    //     }
    // }

    // private function authenticateApp($application)
    // {
    //     // if application DOESNT have BOTH creator and users.
    //     // it is a guest application. it and it's resources are publicly accessible
    //     if ($application->creator()->doesntExist() && $application->users()->doesntExist()) {
    //         return true;
    //     }

    //     $this->authenticate();

    //     $authUser = Auth::user();

    //     $isCreator = $application->creator()->first()->id == $authUser->id;
    //     $isAppUser = $application->users()->where('users.id', $authUser->id)->exists();

    //     if ($isCreator || $isAppUser || $authUser->hasRole(['admin', 'tenant-manager'])) {
    //         return true;
    //     } else {
    //         throw new AuthorizationException('Forbidden Access', 403);
    //     }
    // }

    // private function hasRoleSpecificAccess($resource)
    // {
    //     $restrictedResources = ['users'];

    //     return in_array($resource, $restrictedResources);
    // }

    // private function checkRoleSpecificAccess($resource)
    // {
    //     $this->authenticate();

    //     $authUser = Auth::user();

    //     switch ($resource)
    //     {
    //         case 'users':
    //             if (!$authUser->hasRole('Admin')) {
    //                 throw new AuthorizationException('Forbidden Access', 403);
    //             }
    //             break;

    //         default:
    //             # code...
    //             break;
    //     }
    // }

    // private function canSetPassword($request)
    // {
    //     $resource = new RequestResource($request);

    //     if (isset($resource->attributes()['password'])) {
    //         if ($resource->type() == 'users' && !Auth::user()->hasRole('Admin')) {
    //             abort(403, 'Forbidden Access');
    //         }
    //     }
    // }
}
