<?php

namespace App\Nodifi\ValidationEngine;

use Illuminate\Support\Facades\Log;
use App\Models\Application\Application;
use App\Models\Application\Field;
use App\Models\Application\Validation;
use App\Models\Application\ValidationRule;
use App\Nodifi\ValidationEngine\Validators\NotImplementedValidator;
use App\Nodifi\ValidationEngine\ValidatorInterface;
use App\Nodifi\ValidationEngine\Validators\Validator;
use App\Http\Helpers\JsonApi\RequestResource as JsonApiRequestResource;
use Illuminate\Support\Facades\Config;
use CloudCreativity\LaravelJsonApi\Document\Error;
use Neomerx\JsonApi\Exceptions\JsonApiException;

/**
 * An abstract class containing static functions that allow
 * usage of this validation engine.
 */
abstract class ValidationEngine
{
    /**
     * The resources that can be validated by this validation engine.
     *
     * @var array
     */
    private static $validatableResources = [
        'applications',
        'loans',
        'boxes',
        'purchases',
        'addresses',
        'occupancies',
        'people',
        'businesses',
        'references',
        'assets',
        'liabilities',
        'incomes',
        'expenses',
        'salesforce-cases',
        'bids',
        'bid-lenders'
    ];

    /**
     * Status code constants. If adding more, copy them from here: https://www.restapitutorial.com/httpstatuscodes.html
     *
     */

    protected const STATUS_200 = '200 OK';
    protected const STATUS_400 = '400 Bad Request';

    // public accessors for statuses

    public static function status200()
    {
        return self::STATUS_200;
    }
    public static function status400()
    {
        return self::STATUS_400;
    }

    /**
     * Validates an application in the Nodifi database by running all
     * validation rules for all resources attached to the given application.
     *
     * @param App\Models\Application\Application $application
     *
     * @return array The validations that were run, and their result.
     */
    public static function validateApplication(Application $application)
    {
        Log::debug('in ValidationEngine::validateApplication(' . $application->id . ')');

        // Foreach member of an application.
        foreach (self::$validatableResources as $resource)
        {
            $resourceId = ($resource == 'applications') ? $application->id : 0;

            self::validateResource($application, $resource, $resourceId);
        }

        // Get all validation data for the application.
        $validations = Validation::where('application_id', $application->id)->get();

        // Return it.
        return $validations;
    }

    /**
     * validates a single resource for an application. A resource id can be
     * supplied to validate a single record of a resource in an application.
     *
     * @param App\Models\Application\Application $application
     * @param string $resource
     * @param int $resourceId
     *
     * @return array The validations that were run, and their result.
     */
    public static function validateResource(Application $application, string $resource, int $resourceId = 0)
    {
        Log::debug('in ValidationEngine::validateResource(' . $application->id . ', ' . $resource . ', ' . $resourceId . ')');

        // Delete existing validations for this resource/record.
        self::deleteValidations($application, $resource, $resourceId);

        // Results array.
        $validations = [];

        // Get the validation rules for the resources.
        $validationRules = ValidationRule::where('resource', $resource)
                                            ->where('strict', '0')
                                            ->where('active', 1)
                                            ->whereNotNull('validator')
                                            ->get();

        // For each validation rule.
        foreach ($validationRules as $validationRule)
        {
            // Get the validator.
            $validator = self::createValidatorFromRule($validationRule);

            // Get the eloquent model of the resources we want to validate.
            $eloquentClass = self::getEloquentClass($validationRule->resource);

            // Get validation rule field
            $field = $validationRule->field()->first();

            if (!$eloquentClass) {
                Log::debug('The eloquent class for resource "' . $validationRule->resource . '" does not exist. Skipping this validation rule.');
                continue;
            }

            // Get the records we want to validate.
            if (!$resourceId) // validates all resource records
            {
                if ($resource == 'applications') {
                    $records = $eloquentClass::get();
                }
                else {
                    $records = $eloquentClass::where('application_id', $application->id)->get();
                }
            }
            else // validates specific record
            {
                if ($resource == 'applications') {
                    $records = $eloquentClass::where('id', $resourceId)->get();
                }
                else {
                    $records = $eloquentClass::where('application_id', $application->id)->where('id', $resourceId)->get();
                }
            }

            // Validate each record.
            foreach ($records as $record) {
                // Run validation logic, then generate a message based on
                // it's result.
                try {
                    $passed = $validator->validate($record, $validationRule);
                    $message = $validator->message();
                    $status = self::STATUS_200;
                } catch (\Throwable $ex) {
                    // If the validator throws an error, it means that something is broken
                    // or out of place. In this case, we fail the validation to raise its
                    // awareness, and provide an error message.
                    Log::error($ex);
                    $passed = false;
                    $path = explode('/', $ex->getFile());
                    $message = 'The validator encountered the following error: "' . $ex->getMessage() . ' (' . end($path) . ':' . $ex->getLine() . ')". Please contact support.';
                    $status = self::STATUS_400;
                }

                // Create a validation record in the database.
                $validation = new Validation();
                $validation->rule_resource = $validationRule->resource;
                $validation->rule_name = $validationRule->name;
                $validation->rule_level = $validationRule->level;
                $validation->passed = $passed;
                $validation->message = $message;
                $validation->status = $status;
                $validation->application()->associate($application);
                if (!empty($field)) {
                    $validation->field()->associate($field);
                }
                $validation->validationRule()->associate($validationRule);
                $validation->field()->associate(Field::find($validationRule->field_id));
                $validation->validatable()->associate($record);
                $validation->save();
                $validations[] = $validation;
            }
        }

        return $validations;
    }

    public static function validateRequest($request)
    {
        $resource = new JsonApiRequestResource($request);

        // Get the validation rules for the resources.
        $rules = ValidationRule::where('resource', $resource->type())
                                ->where('strict', '1')
                                ->where('validator', '!=', 'Laravel')
                                ->get();

        // For each validation rule.
        foreach ($rules as $rule) {
            // Get the validator.
            $validator = self::createValidatorFromRule($rule);

            try {
                $validator->validateRequest($resource, $rule);

                if ( !$validator->passed() )
                {
                    $title = $rule->validator;
                    $detail = $validator->message();

                    return [$title, $detail];
                }
            } catch (\Throwable $ex) {

                // If the validator throws an error, it means that something is broken
                // or out of place. In this case, we fail the validation to raise its
                // awareness, and provide an error message.
                Log::error($ex);
                $path = explode('/', $ex->getFile());

                $title = "$rule->validator Exception";
                $detail = 'The validator encountered the following error: "' . $ex->getMessage() . ' (' . end($path) . ':' . $ex->getLine() . ')". Please contact support.';

                return [$title, $detail];
            }
        }

        return null;
    }

    /**
     * Attempts to find a validator with the correct name for this
     * rule. If one does not exist, a default one will be returned.
     */
    private static function createValidatorFromRule(ValidationRule $validationRule): Validator
    {
        $class = '\App\Nodifi\ValidationEngine\Validators\\' . $validationRule->validator . 'Validator';
        Log::debug('Attempting to create class: ' . $class);

        if (class_exists($class)) {
            Log::debug('Creating class: ' . $class);
            return new $class();
        } else {
            Log::debug('Class not found: ' . $class);
            return new NotImplementedValidator();
        }
    }

    /**
     * Deletes all validations related to an application, resource, or record.
     */
    private static function deleteValidations(Application $application, string $resource = '', int $resourceId = 0)
    {
        if ($resource && $resourceId) {
            $model = self::getEloquentClass($resource);
            $obj = new $model();
            Validation::where('application_id', $application->id)
                ->where('validatable_type', $obj->type)
                ->where('validatable_id', $resourceId)
                ->delete();
        } else if ($resource) {
            $model = self::getEloquentClass($resource);
            $obj = new $model();
            Validation::where('application_id', $application->id)
                ->where('validatable_type', $obj->type)
                ->delete();
        } else {
            Validation::where('application_id', $application->id)->delete();
        }
    }

    /**
     * Attempts to find the eloquent model for the given resource using
     * the json api config.
     */
    private static function getEloquentClass(string $resource): string
    {
        Log::debug('Eloquent class for resource ' . $resource . ': ' . Config::get('json-api-v1.resources.' . $resource));
        $eloquentClass = Config::get('json-api-v1.resources.' . $resource);

        if (class_exists($eloquentClass)) {
            Log::debug('Eloquent class exists.');
            return $eloquentClass;
        } else {
            Log::debug('Eloquent class does not exist.');
            return '';
        }
    }

    public static function getValidatableResources()
    {
        return self::$validatableResources;
    }
}
