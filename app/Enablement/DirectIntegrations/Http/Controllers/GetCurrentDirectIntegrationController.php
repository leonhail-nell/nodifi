<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Http\Controllers;

use App\Enablement\DirectIntegrations\Actions\ResolveValidationStepStatus;
use App\Enablement\DirectIntegrations\Contracts\LenderSpecifics;
use App\Enablement\DirectIntegrations\Data\Responses\DirectIntegrationData;
use App\Enablement\DirectIntegrations\Data\Responses\SubmissionSummaryData;
use App\Enablement\DirectIntegrations\Enums\DirectIntegrationStepStatus;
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

        return new DirectIntegrationData(
            lenderSpecificForm: $lenderSpecifics?->form(),
            validationStatus: $resolveValidationStepStatus($application),
            lenderSpecificDataStatus: filled($spec)
                ? DirectIntegrationStepStatus::fromBoolean($specification->run($spec)->passes())
                : DirectIntegrationStepStatus::Valid,
            lenderSubmissionStatus: DirectIntegrationStepStatus::Invalid,
            submissionSummary: SubmissionSummaryData::fromApplication($application),
        );
    }
}
