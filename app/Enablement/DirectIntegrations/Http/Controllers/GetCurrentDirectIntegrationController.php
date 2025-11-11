<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Http\Controllers;

use App\Enablement\DirectIntegrations\Actions\ResolveValidationStepStatus;
use App\Enablement\DirectIntegrations\Contracts\LenderSpecifics;
use App\Enablement\DirectIntegrations\Data\Responses\DirectIntegrationData;
use App\Enablement\DirectIntegrations\Data\Responses\SubmissionSummaryData;
use App\Enablement\DirectIntegrations\Enums\DirectIntegrationStepStatus;
use App\Lenders\Credentials\Credentials;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Services\Specification;

class GetCurrentDirectIntegrationController
{
    public function __invoke(
        Application $application,
        ?LenderSpecifics $lenderSpecifics,
        ResolveValidationStepStatus $resolveValidationStepStatus,
        Specification $specification,
    ) {
        $spec = $lenderSpecifics?->specification($application);

        $validationStatus = $resolveValidationStepStatus($application);

        $lenderSpecificDataStatus = filled($spec)
                ? DirectIntegrationStepStatus::fromBoolean($specification->run($spec)->passes())
                : DirectIntegrationStepStatus::Valid;

        $hasCredentials = (bool) rescue(fn () => Credentials::forApplication($application), false, report: false);

        return new DirectIntegrationData(
            lenderName: $application->loan?->actualLender?->name ?: '',
            lenderSpecificForm: $lenderSpecifics?->form(),
            validationStatus: $validationStatus,
            lenderSpecificDataStatus: $lenderSpecificDataStatus,
            lenderSubmissionStatus: (
                $validationStatus === DirectIntegrationStepStatus::Valid &&
                $lenderSpecificDataStatus === DirectIntegrationStepStatus::Valid &&
                $hasCredentials
            )
                ? DirectIntegrationStepStatus::Valid
                : DirectIntegrationStepStatus::Invalid,
            submissionSummary: SubmissionSummaryData::fromApplication($application),
            hasCredentials: $hasCredentials,
            hasSuccessfulSubmission: filled($application->successfulLenderSubmission()),
            hasLenderSpecifics: filled($lenderSpecifics),
        );
    }
}
