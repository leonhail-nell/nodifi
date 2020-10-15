<?php

namespace App\Http\Controllers;

use CloudCreativity\LaravelJsonApi\Http\Controllers\JsonApiController as JAC;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use App\Http\Helpers\RouteHelpers;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Nodifi\ValidationEngine\ValidationEngine;
use CloudCreativity\LaravelJsonApi\Document\Error;
use Neomerx\JsonApi\Exceptions\JsonApiException;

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
        $this->runValidations($record);
    }

    // runs this before the record is updated
    protected function updated($record, $request) {
        $this->runValidations($record);
    }

    // for fetching of specific resource
    protected function reading($record, $request) {
        $this->runValidations($record);
    }

    private function runValidations($record)
    {
        $validate = config('models.validate');
        $resource = config('models.validate.resource');
        $validateType = config('models.validate.type');

        $allowedResources = ValidationEngine::getValidatableResources();

        if (!isset($validate) && !in_array($resource, $allowedResources)) return;

        // run non-strict rules

        $resourceId = $record->id;

        if ($validateType == 'app') {
            if ($record instanceof Application)
            {
                ValidationEngine::validateApplication($record);
            }
            // # if not instance of Application, get the related application instance and pass that as param to the validateApplication
            ValidationEngine::validateApplication($record->getRelations()['application']);
        } else if ($validateType == 'this') {
            if ($resource == 'applications')
            {
                $application = $record;
            }
            else
            {
                $application = $record->application()->first();
            }
            ValidationEngine::validateResource($application, $resource, $resourceId);
        }
    }
}
