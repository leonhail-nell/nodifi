<?php

namespace App\Http\Controllers;

use App\Nodifi\ValidationEngine\ValidationEngine;
use CloudCreativity\LaravelJsonApi\Http\Controllers\JsonApiController as JAC;
use CloudCreativity\LaravelJsonApi\Http\Requests\ValidatedRequest;

class JsonApiController extends JAC
{
    // ! DO NOT UPDATE
    // * USE Fam Adapter (see adapters of BidLenders, Bids, Calculations)
    const FAM_RESOURCES = [
        'loans', 'people', 'businesses', 'references', 'purchases', 'addresses', 'occupancies',
            'incomes', 'expenses', 'assets', 'liabilities', 'boxes', 'parts',
    ];

    // runs this before the record is created
    protected function creating($request)
    {
        $this->runRequestValidations($request);
    }

    // runs this before the record is updated
    protected function updating($record, $request)
    {
        $this->runRequestValidations($request);
    }

    // runs this after the record is created
    protected function created($record, $request)
    {
        $this->runValidations($record, $request);
    }

    // runs this after the record is updated
    protected function updated($record, $request)
    {
        $this->runValidations($record, $request);
    }

    // for fetching of specific record in a resource
    protected function reading($record, $request)
    {
        $this->runValidations($record, $request);
    }

    private function runValidations($record, ValidatedRequest $request)
    {
        $validate = config('models.validate');
        $resource = $request->getResourceType();

        $allowedResources = ValidationEngine::getValidatableResources();

        if (! isset($validate) || ! in_array($resource, $allowedResources)) {
            return;
        }

        // run non-strict rules

        // # if resource is not applications, get the related application instance
        if ($resource == 'applications') {
            $application = $record;
        } else {
            $application = $record->application()->first();

            // check if record has related application
            if (is_null($application)) {
                abort(400, 'Resource does not contain required application relationship. Cannot validate.');
            }
        }

        if ($validate == 'app') {
            ValidationEngine::validateApplication($application);
        } elseif ($validate == 'this') {
            ValidationEngine::validateResource($application, $resource, $record->id);
        }
    }

    private function runRequestValidations($request)
    {
        if ($error = ValidationEngine::validateRequest($request)) {
            abort(422, $error);
        }
    }
}
