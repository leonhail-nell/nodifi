<?php

namespace App\Nodifi\ValidationEngine;

use App\Http\Helpers\JsonApi\RequestResource as JsonApiRequestResource;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Validation;
use App\Models\Application\ValidationRule;
use App\Nodifi\ValidationEngine\Validators\NotImplementedValidator;
use App\Nodifi\ValidationEngine\Validators\StrictRulesValidator;
use App\Nodifi\ValidationEngine\Validators\Validator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * An abstract class containing static functions that allow
 * usage of this validation engine.
 */
abstract class ValidationEngine
{
    /**
     * Status code constants. If adding more, copy them from here: https://www.restapitutorial.com/httpstatuscodes.html.
     */
    protected const STATUS_200 = '200 OK';

    protected const STATUS_400 = '400 Bad Request';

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
        'subs',
        'bids',
        'bid-lenders',
    ];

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
     */
    public static function validateApplication($application): Collection
    {
        // Foreach member of an application.
        foreach (self::$validatableResources as $resource) {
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
     */
    public static function validateResource(Application $application, string $resource, int $resourceId = 0): array
    {
        // Delete existing validations for this resource/record.
        self::deleteValidations($application, $resource, $resourceId);

        // Results array.
        $validations = [];

        // Get the validation rules for the resources.
        /** @var \Illuminate\Support\Collection<int, \App\Models\Application\ValidationRule> */
        $validationRules = ValidationRule::query()
            ->where([
                'resource' => $resource,
                'strict' => 0,
                'active' => 1,
            ])
            ->whereNotNull('validator')
            ->get();

        // For each validation rule.
        foreach ($validationRules as $validationRule) {
            // Get the validator.
            $validator = self::createValidatorFromRule($validationRule);

            // Get the eloquent model of the resources we want to validate.
            $eloquentClass = Resources::getClass($validationRule->resource);

            if (! $eloquentClass) {
                Log::warning('Eloquent class for resource does not exist. Skipping validation rule.', [
                    'rule' => $validationRule->name,
                    'resource' => $validationRule->resource,
                ]);

                continue;
            }

            // Get the records we want to validate.
            if (! $resourceId) { // validates all resource records
                if ($resource == 'applications') {
                    $records = $eloquentClass::get();
                } else {
                    $records = $eloquentClass::where('application_id', $application->id)->get();
                }
            } else { // validates specific record
                if ($resource == 'applications') {
                    $records = $eloquentClass::where('id', $resourceId)->get();
                } else {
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
                } catch (Throwable $ex) {
                    // If the validator throws an error, it means that something is broken
                    // or out of place. In this case, we fail the validation to raise its
                    // awareness, and provide an error message.
                    Log::error($ex);
                    $passed = false;
                    $path = explode('/', $ex->getFile());
                    $message = 'The validator encountered the following error: "'.$ex->getMessage().' ('.end($path).':'.$ex->getLine().')". Please contact support.';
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
                $validation->field()->associate($validationRule->field_id);
                $validation->validationRule()->associate($validationRule);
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
        $rules = ValidationRule::where([
            'resource' => $resource->type(),
            'strict' => 1,
            'active' => 1,
            ['validator', '!=', 'Laravel'],
        ])->get();

        // For each validation rule.
        foreach ($rules as $rule) {
            // Get the validator.
            $validator = self::createValidatorFromRule($rule);

            try {
                $validator->validateRequest($resource, $rule);

                if (! $validator->passed()) {
                    return $validator->message();
                }
            } catch (Throwable $ex) {
                // If the validator throws an error, it means that something is broken
                // or out of place. In this case, we fail the validation to raise its
                // awareness, and provide an error message.
                Log::error($ex);
                $path = explode('/', $ex->getFile());

                $message = 'The validator encountered the following error: "'.$ex->getMessage().' ('.end($path).':'.$ex->getLine().')". Please contact support.';

                return $message;
            }
        }

        $validator = new StrictRulesValidator();
        $validator->validateRequest($resource, new ValidationRule());

        if (! $validator->passed()) {
            return $validator->message();
        }
    }

    public static function getValidatableResources()
    {
        return self::$validatableResources;
    }

    /**
     * Attempts to find a validator with the correct name for this
     * rule. If one does not exist, a default one will be returned.
     */
    private static function createValidatorFromRule(ValidationRule $validationRule): Validator
    {
        /**
         * Rule validators use Laravel's built-in validation Rule objects.
         *
         * @link https://laravel.com/docs/6.x/validation#using-rule-objects
         */
        if ($validationRule->validator === 'Rule') {
            return new NotImplementedValidator();
        }

        $class = '\App\Nodifi\ValidationEngine\Validators\\'.$validationRule->validator.'Validator';

        if (class_exists($class)) {
            return new $class();
        }

        Log::debug('Validation class not found', [
            'class' => $class,
            'validator' => $validationRule->validator,
        ]);

        return new NotImplementedValidator();
    }

    /**
     * Deletes all validations related to an application, resource, or record.
     */
    private static function deleteValidations(
        Application $application,
        string $resource = '',
        int $resourceId = 0,
    ): void {
        if (! $resource && ! $resourceId) {
            Validation::where('application_id', $application->id)->delete();
        }

        return;

        $obj = Resources::getModel($resource);

        if ($resource && $resourceId) {
            Validation::where([
                'application_id' => $application->id,
                'validatable_type' => $obj->type,
                'validatable_id' => $resourceId,
            ])->delete();
        } elseif ($resource) {
            Validation::where([
                'application_id' => $application->id,
                'validatable_type' => $obj->type,
            ])->delete();
        }
    }
}
