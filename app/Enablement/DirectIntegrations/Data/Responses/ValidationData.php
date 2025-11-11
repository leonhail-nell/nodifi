<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses;

use App\Data\Data;
use App\Enablement\ApplicationValidation\Data\Responses\ApplicationData;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Data\SpecificationResult;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ValidationData extends Data
{
    public function __construct(
        public ComplianceData $compliance,
        public ApplicationData $application,
    ) {}

    public static function fromSpecificationResult(
        Application $application,
        ?SpecificationResult $result = null,
    ): self {
        return new self(
            compliance: ComplianceData::fromApplication(
                application: $application
            ),
            application: ApplicationData::fromSpecificationResult(
                application: $application,
                result: $result
            ),
        );
    }
}
