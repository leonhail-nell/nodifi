<?php

namespace App\CalculationEngine;

use Illuminate\Support\Facades\Log;
use App\Models\Application\Application;
use App\Models\Application\Calculation;
use App\Http\Helpers\JsonApi\RequestResource as JsonApiRequestResource;
use Illuminate\Support\Facades\Config;

abstract class CalculationEngine
{
    /**
     * The resources that can be calculated by this calculation engine.
     *
     * @var array
     */
    private static $calculableResources = [
        'applications'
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
     * Calculates values in the application by running all
     * calculations supported for all resources attached to the given application.
     *
     * @param App\Models\Application\Application $application
     *
     * @return array The calculations that were run, and their result.
     */
    public static function calculateValuesInApplication(Application $application)
    {
        Log::debug('in CalculationEngine::calculateValuesInApplication(' . $application->id . ')');

        self::calculateValuesInResource($application, 'applications', $application->id);

        // Get all calculation data for the application.
        $calculations = Calculation::where('application_id', $application->id)->get();

        return $calculations;
    }

    /**
     * Calculates the supported values/attributes
     *
     * @param App\Models\Application\Application $application
     * @param string $resource
     * @param int $resourceId
     *
     * @return array The calculations that were run, and their result.
     */
    public static function calculateValuesInResource(Application $application, string $resource, int $resourceId = 0)
    {
        Log::debug('in CalculationEngine::calculateValuesInResource(' . $application->id . ', ' . $resource . ', ' . $resourceId . ')');

        // Get the eloquent model of the resources we want to calculate.
        $eloquentClass = self::getEloquentClass($resource);

        $record = $eloquentClass::where('id', $resourceId)->first();

        if (isset($record->calculation)) {

            // Update a calculation record in the database.
            $calculation = Calculation::where('application_id', $record->id)->first();
            $calculation->application_type       = $record->calculation->application_type;
            $calculation->loan_type              = $record->calculation->loan_type;
            $calculation->loan_amount            = $record->calculation->loan_amount;
            $calculation->primary_applicant_id   = $record->calculation->primary_applicant_id;
            $calculation->primary_applicant_type = $record->calculation->primary_applicant_type;
            $calculation->application()->associate($record);
            $calculation->save();

        } else {

            // Create a calculation record in the database.
            $calculation = new Calculation();
            $calculation->application_type       = $record->applicationType();
            $calculation->loan_type              = $record->loanType();
            $calculation->loan_amount            = $record->loanAmount();
            $calculation->primary_applicant_id   = $record->isConsumer() ? $record->primaryApplicantId() : $record->primaryBusinessId();
            $calculation->primary_applicant_type = $record->primaryApplicantType();
            $calculation->application()->associate($record);
            $calculation->save();

        }

        return $calculation;
    }

    public static function calculateValuesInRequest($request)
    {
        $resource = new JsonApiRequestResource($request);

        // Get the eloquent model of the resources we want to calculate.
        $eloquentClass = self::getEloquentClass($resource->type());

        $record = $eloquentClass::where('id', $resource->id())->first();

        if (isset($record->calculation)) {

            // Update a calculation record in the database.
            $calculation = Calculation::where('application_id', $record->id)->first();
            $calculation->application_type       = $record->calculation->application_type;
            $calculation->loan_type              = $record->calculation->loan_type;
            $calculation->loan_amount            = $record->calculation->loan_amount;
            $calculation->primary_applicant_id   = $record->calculation->primary_applicant_id;
            $calculation->primary_applicant_type = $record->calculation->primary_applicant_type;
            $calculation->application()->associate($record);
            $calculation->save();

        } else {

            // Create a calculation record in the database.
            $calculation = new Calculation();
            $calculation->application_type       = $record->applicationType();
            $calculation->loan_type              = $record->loanType();
            $calculation->loan_amount            = $record->loanAmount();
            $calculation->primary_applicant_id   = $record->isConsumer() ? $record->primaryApplicantId() : $record->primaryBusinessId();
            $calculation->primary_applicant_type = $record->primaryApplicantType();
            $calculation->application()->associate($record);
            $calculation->save();

        }

        return $calculation;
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

    public static function getCalculableResources()
    {
        return self::$calculableResources;
    }
}
