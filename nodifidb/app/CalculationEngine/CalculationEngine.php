<?php

namespace App\CalculationEngine;

use Illuminate\Support\Facades\Log;
use App\Models\Application\Application;
use App\Models\Application\Calculation;
use App\Http\Helpers\JsonApi\RequestResource as JsonApiRequestResource;
use Illuminate\Support\Facades\Config;
use App\Http\Helpers\JsonApi\Resources;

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

        // Delete existing calculation for this resource/record.
        self::deleteCalculation($application, $resource);

        // Get the eloquent model of the resources we want to calculate.
        $eloquentClass = Resources::getClass($resource);

        $record = $eloquentClass::where('id', $resourceId)->first();

        $record = $resource == 'applications' ? $record : $record->application()->first();

        // Create a calculation record in the database.
        $calculation = new Calculation();
        $calculation->application_type       = $record->applicationType();
        $calculation->loan_type              = $record->loanType();
        $calculation->loan_amount            = $record->loanAmount();
        $calculation->primary_applicant_id   = $record->isConsumer() ? $record->primaryApplicantId() : $record->primaryBusinessId();
        $calculation->primary_applicant_type = $record->primaryApplicantType();
        $calculation->application()->associate($record);
        $calculation->save();

        return $calculation;
    }

    public static function calculateValuesInRequest($request)
    {
        $resource = new JsonApiRequestResource($request);
        $resourceType = $resource->type();

        // Get the eloquent model of the resources we want to calculate.
        $eloquentClass = Resources::getClass($resourceType);

        $record = $eloquentClass::where('id', $resource->id())->first();
        $record = $resourceType == 'applications' ? $record : $record->application()->first();

        // Delete existing calculation for this resource/record.
        self::deleteCalculation($record);

        // Create a calculation record in the database.
        $calculation = new Calculation();
        $calculation->application_type       = $record->applicationType();
        $calculation->loan_type              = $record->loanType();
        $calculation->loan_amount            = $record->loanAmount();
        $calculation->primary_applicant_id   = $record->isConsumer() ? $record->primaryApplicantId() : $record->primaryBusinessId();
        $calculation->primary_applicant_type = $record->primaryApplicantType();
        $calculation->application()->associate($record);
        $calculation->save();

        return $calculation;
    }

    /**
     * Deletes calculation related to an application, resource, or record.
     */
    private static function deleteCalculation(Application $application)
    {
        Calculation::where('application_id', $application->id)->delete();
    }

    public static function getCalculableResources()
    {
        return self::$calculableResources;
    }
}
