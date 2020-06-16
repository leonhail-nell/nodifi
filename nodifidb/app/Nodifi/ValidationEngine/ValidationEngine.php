<?php

namespace App\Nodifi\ValidationEngine;

use Illuminate\Support\Facades\Log;
use App\Models\Application\Application;
use App\Models\Application\Validation;
use App\Models\Application\ValidationRule;
use App\Nodifi\ValidationEngine\Validators\NotImplementedValidator;
use App\Nodifi\ValidationEngine\ValidatorInterface;
use Illuminate\Support\Facades\Config;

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
    ];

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

        // Delete all current validations.
        Validation::where('application_id', $application->id)->delete();

        // Foreach member of an application.
        foreach (self::$validatableResources as $resource) {
            // Validate the resource.
            self::validateResource($application, $resource);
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

        // Results array.
        $validations = [];

        // Get the validation rules for the resources.
        $validationRules = ValidationRule::where('resource', $resource)->get();

        // For each validation rule.
        foreach ($validationRules as $validationRule) {
            // Get the validator.
            $validator = self::createValidatorFromRule($validationRule);

            // Get the eloquent model of the resources we want to validate.
            $eloquentClass = self::getEloquentClass($validationRule->resource);

            if (!$eloquentClass) {
                Log::debug('The eloquent class for resource "' . $validationRule->resource . '" does not exist. Skipping this validation rule.');
                continue;
            }

            // Get the records we want to validate.
            if (!$resourceId) {
                $records = $eloquentClass::where('application_id', $application->id)->get();
            } else {
                $records = $eloquentClass::where('application_id', $application->id)->where('id', $resourceId)->get();
            }

            // Validate each record.
            foreach($records as $record) {
                // Run validation logic, then generate a message based on
                // it's result.
                $passed = $validator->validate($record, $validationRule->data);
                $message = $validator->message();

                // Create a validation record in the database.
                $validation = new Validation();
                $validation->rule = $validationRule->name;
                $validation->passed = $passed;
                $validation->message = $message;
                $validation->application()->associate($application);
                $validation->validationRule()->associate($validationRule);
                $validation->validatable()->associate($record);
                $validation->save();
                $validations[] = $validation;
            }
        }

        return $validations;
    }

    /**
     * Attempts to find a validator with the correct name for this
     * rule. If one does not exist, a default one will be returned.
     */
    private static function createValidatorFromRule(ValidationRule $validationRule): ValidatorInterface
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
}
