<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses;

use App\Data\Data;
use App\Enablement\DirectIntegrations\Enums\DirectIntegrationStepStatus;
use App\Enablement\DirectIntegrations\Enums\LenderSpecificForm;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class DirectIntegrationData extends Data
{
    public function __construct(
        public string $lenderName,
        public ?LenderSpecificForm $lenderSpecificForm,
        public DirectIntegrationStepStatus $validationStatus,
        public DirectIntegrationStepStatus $lenderSpecificDataStatus,
        public DirectIntegrationStepStatus $lenderSubmissionStatus,
        public SubmissionSummaryData $submissionSummary,
        public bool $hasCredentials,
        public bool $canEditCredentials,
        public bool $hasSuccessfulSubmission,
        public bool $hasLenderSpecifics,
    ) {}
}
