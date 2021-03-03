<?php

namespace App\Http\Controllers;

use Neomerx\JsonApi\Exceptions\JsonApiException;
use CloudCreativity\LaravelJsonApi\Http\Controllers\JsonApiController as JAC;
use CloudCreativity\LaravelJsonApi\Document\Error;
use CloudCreativity\LaravelJsonApi\Http\Requests\ValidatedRequest;
use App\Http\Helpers\RouteHelpers;
use App\Nodifi\ValidationEngine\ValidationEngine;
use App\CalculationEngine\CalculationEngine;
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
        $this->runRequestCalculations($request);
    }

    // runs this before the record is updated
    protected function updating($record, $request) {
        $this->validateFamRelationship($request);
        $this->runRequestValidations($request);
        $this->runCalculations($record, $request);
    }

    // runs this after the record is created
    protected function created($record, $request) {
        $this->runValidations($record, $request);
        $this->runCalculations($record, $request);
    }

    // runs this after the record is updated
    protected function updated($record, $request) {
        $this->runValidations($record, $request);
        $this->runCalculations($record, $request);
    }

    // for fetching of specific record in a resource
    protected function reading($record, $request) {
        $this->runValidations($record, $request);
        $this->runCalculations($record, $request);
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

    private function runCalculations($record, $request)
    {
        $calculate = config('models.calculate');
        $resource = $request->getResourceType();

        $allowedResources = CalculationEngine::getCalculableResources();

        if (!isset($calculate) || !in_array($resource, $allowedResources)) return;

        CalculationEngine::calculateValuesInApplication($record);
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

    private function runRequestCalculations($request)
    {
        $calculate = config('models.calculate');
        $resource = $request->getResourceType();

        $allowedResources = CalculationEngine::getCalculableResources();

        if (!isset($calculate) || !in_array($resource, $allowedResources)) return;

        CalculationEngine::calculateValuesInRequest($request);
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

        $appId = $this->getApplication($relationships, $requestResource);

        foreach($relationships as $relationship => $data)
        {
            foreach($data as $record)
            {
                list($type, $id) = $record;

                if (!in_array($type, self::FAM_RESOURCES)) return;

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

    public function getApplication(&$relationships, $requestResource)
    {
        switch ($requestResource->requestMethod())
        {
            case 'create':
                if (!isset($relationships['application'])) {
                    abort(400, "Cannot create resource without application.");
                }
                break;

            case 'update':
                    $id = $requestResource->id();
                    $type = $requestResource->type();

                    $application = Resources::getClass($type)::find($id)->application();

                    // note: if for some reason the fam record doesn't have an application related to it and it's being updated, we require application relationship
                    if ($application->doesntExist() && !isset($relationships['application'])) {
                        abort(400, "Resource isn't related to any application. Cannot update resource without application.");
                    }
                    // note: if application does exist and no application relationship provided, return that application
                    else if (!isset($relationships['application'])) {
                        return $application->first()->id;
                    }
                break;

            default: break;
        }

        $authUser = Auth::user();

        list($type, $id) = array_pop($relationships['application']);
        unset($relationships['application']);

        $application = Resources::getClass($type)::find($id);

        $forbiddenAccess = true;

        if ($application->isGuest()) {
            $forbiddenAccess = false;
        }
        else if (is_null($authUser))
        {
            if ($application->isGuest()) {
                $forbiddenAccess = false;
            }
        }
        else
        {
            if ($authUser->hasPermission(['create', 'update'], $type, 'all')) {
                $forbiddenAccess = false;
            }

            if ($authUser->hasPermission(['create', 'update'], $type, 'organisation')) {
                /**
                 * todo:
                 * * do some logic to determine if application is under organisation
                 * * if so, $forbiddenAccess = false;
                 * */
            }

            if ($authUser->hasPermission(['create', 'update'], $type, 'group')) {
                /**
                 * todo:
                 * * do some logic to determine if application is under group
                 * * if so, $forbiddenAccess = false;
                 * */
            }

            if ($authUser->hasPermission(['create', 'update'], $type, 'own'))
            {
                $isCreator = $application->creator()->where('id', $authUser->id)->exists();
                $isUser = $application->users()->where('id', $authUser->id)->exists();

                if ($isCreator || $isUser) {
                    $forbiddenAccess = false;
                }
            }
        }

        if ($forbiddenAccess) {
            abort(403, "Forbidden Access: Cannot relate $type with id $id.");
        }

        return $application->id;
    }
}
