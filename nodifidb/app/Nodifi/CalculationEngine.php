<?php

namespace App\Nodifi;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Models\Application\Calculation;
use Illuminate\Support\Facades\Log;

abstract class CalculationEngine
{
    /**
     * The resources that can be calculated by this calculation engine.
     *
     * @var array
     */
    private static $calculableResources = [
        'applications',
    ];

    /**
     * Status code constants. If adding more, copy them from here: https://www.restapitutorial.com/httpstatuscodes.html.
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
     */
    public static function calculateValuesInApplication(Application $application): Calculation
    {
        Log::debug('in CalculationEngine::calculateValuesInApplication('.$application->id.')');

        $calculation = self::calculateValuesInResource($application, 'applications', $application->id);

        $application->setRelation('calculation', $calculation);

        return $calculation;
    }

    /**
     * Calculates the supported values/attributes.
     */
    public static function calculateValuesInResource(
        Application $application,
        string $resource,
        int $resourceId = 0
    ): Calculation {
        Log::debug('in CalculationEngine::calculateValuesInResource('.$application->id.', '.$resource.', '.$resourceId.')');

        // Delete existing calculation for this resource/record.
        self::deleteCalculation($application);

        // Given that we are always going to calculatie values for a resource that
        // belongs to $application, we will either have the application already,
        // or we need to return it relative to the resource that is loaded.
        $record = $resource === 'applications'
            ? $application
            : Resources::getModel($resource)->with('application')->firstWhere('id', $resourceId)->application;

        // Create a calculation record in the database.
        return tap(Calculation::make()->forceFill([
            'application_id' => $record->getKey(),
            'application_type' => $record->applicationType(),
            'loan_amount' => $record->loanAmount(),
            'primary_applicant_id' => $record->primaryApplicantId(),
            'primary_applicant_type' => $record->primaryApplicantType(),
            'app_loan_type' => $record->appLoanType(),
            'primary_applicant_name' => $record->primaryApplicantName(),
        ]), fn (Calculation $calculation) => $calculation->save());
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
