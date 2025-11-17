<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Http\Controllers;

use App\Enablement\DirectIntegrations\Actions\ResolveValidationStepStatus;
use App\Enablement\DirectIntegrations\Contracts\LenderSpecifics;
use App\Enablement\DirectIntegrations\Data\Responses\DirectIntegrationData;
use App\Enablement\DirectIntegrations\Data\Responses\SubmissionSummaryData;
use App\Enablement\DirectIntegrations\Enums\DirectIntegrationStepStatus;
use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Services\Specification;
use Illuminate\Http\Request;

class GetCurrentDirectIntegrationController
{
    public function __invoke(
        Request $request,
        Application $application,
        ?LenderSpecifics $lenderSpecifics,
        SupportedDirectIntegration $supportedDirectIntegration,
        ResolveValidationStepStatus $resolveValidationStepStatus,
        Specification $specification,
    ) {
        $spec = $lenderSpecifics?->specification($application);

        $validationStatus = $resolveValidationStepStatus($application);

        $lenderSpecificDataStatus = filled($spec)
            ? DirectIntegrationStepStatus::fromBoolean($specification->run($spec)->passes())
            : DirectIntegrationStepStatus::Valid;

        $hasCredentials = (bool) rescue(
            callback: fn () => $supportedDirectIntegration->credentials($application, $request->authenticatedUser()),
            report: false,
        );

        return new DirectIntegrationData(
            lenderName: $application->loan?->actualLender?->name ?: '',
            lenderSpecificForm: $lenderSpecifics?->form(),
            validationStatus: $validationStatus,
            lenderSpecificDataStatus: $lenderSpecificDataStatus,
            lenderSubmissionStatus: (
                $application->lenderSubmissions->contains->isSuccessful()
                && $hasCredentials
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
