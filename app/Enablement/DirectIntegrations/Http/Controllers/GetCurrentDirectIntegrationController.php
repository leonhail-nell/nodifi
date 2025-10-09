<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Http\Controllers;

use App\Enablement\DirectIntegrations\Actions\ResolveValidationStepStatus;
use App\Enablement\DirectIntegrations\Contracts\LenderSpecifics;
use App\Enablement\DirectIntegrations\Data\Responses\DirectIntegrationData;
use App\Enablement\DirectIntegrations\Enums\DirectIntegrationStepStatus;
use App\Models\Application\Application;

class GetCurrentDirectIntegrationController
{
    public function __invoke(
        Application $application,
        ?LenderSpecifics $lenderSpecifics,
        ResolveValidationStepStatus $ResolveValidationStepStatus,
    ) {
        return new DirectIntegrationData(
            lenderSpecificForm: $lenderSpecifics?->form(),
            validationStatus : $ResolveValidationStepStatus($application),
            lenderSpecificDataStatus : DirectIntegrationStepStatus::Invalid,
            lenderSubmissionStatus : DirectIntegrationStepStatus::Invalid,
        );
    }
}
