<?php

declare(strict_types=1);

namespace App\Nodifi;

use App\Models\Application\Application;
use App\Models\Application\Calculation;

abstract class CalculationEngine
{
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

        // Create a calculation record in the database.
        $calculation = $application->calculation()->forceCreate([
            'application_type' => $application->applicationType(),
            'loan_amount' => $application->loanAmount(),
            'primary_applicant_id' => $application->primaryApplicantId(),
            'primary_applicant_type' => $application->primaryApplicantType(),
            'app_loan_type' => $application->appLoanType(),
            'application_name' => $application->applicationName(),
        ]);

        return $calculation;
    }
}
