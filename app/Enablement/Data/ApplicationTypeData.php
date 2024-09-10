<?php

declare(strict_types=1);

namespace App\Enablement\Data;

use App\Data\Data;
use App\Models\Application\Application;
use App\Nodifi\Enum\ApplicantType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ApplicationTypeData extends Data
{
    public function __construct(
        public readonly ?ApplicantType $type,
        public readonly bool $isForBusinessUse,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self(
            type: $application->applicant_type,
            isForBusinessUse: $application->isCommercial(),
        );
    }
}
