<?php

namespace App\Nodifi;

use App\Models\Application\Application;
use App\Models\Application\Calculation;

abstract class CalculationEngine
{
    /**
     * Status code constants. If adding more, copy them from here: https://www.restapitutorial.com/httpstatuscodes.html.
     */
    protected const STATUS_200 = '200 OK';

    protected const STATUS_400 = '400 Bad Request';

    /**
     * The resources that can be calculated by this calculation engine.
     *
     * @var array
     */
    private static $calculableResources = [
        'applications',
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
     * Calculates values in the application by running all
     * calculations supported for all resources attached to the given application.
     */
    public static function calculateValuesInApplication(Application $application): Calculation
    {
        // Delete existing calculation for this resource/record.
        $application->calculation()->delete();

        $application = $application->withoutRelations();

        $application->load([
            'loan',
            'people.parentParts',
            'businesses' => fn ($q) => $q->with('childParts', 'parentParts'),
        ]);

        $application->forceFill([
            'type' => null,
        ])->save();

        // Create a calculation record in the database.
        $calculation = $application->calculation()->forceCreate([
            'application_type' => $application->applicationType(),
            'loan_amount' => $application->loanAmount(),
            'primary_applicant_id' => $application->primaryApplicantId(),
            'primary_applicant_type' => $application->primaryApplicantType(),
            'app_loan_type' => $application->appLoanType(),
            'application_name' => $application->applicationName(),
        ]);

        $application->forceFill([
            'type' => $calculation->application_type,
        ])->save();

        return $calculation;
    }

    public static function getCalculableResources()
    {
        return self::$calculableResources;
    }
}
