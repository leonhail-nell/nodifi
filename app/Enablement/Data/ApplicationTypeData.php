<?php

declare(strict_types=1);

namespace App\Enablement\Data;

use App\Data\Data;
use App\Enums\Applications\ApplicationFormType;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\LoanType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ApplicationTypeData extends Data
{
    public function __construct(
        public readonly ?ApplicationFormType $applicationFormType,
        public readonly ?LoanType $loanType,
        public readonly bool $isForBusinessUse,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self(
            applicationFormType: $application->application_form_type,
            loanType: LoanType::tryFrom($application->loan?->loan_type),
            isForBusinessUse: $application->isCommercial(),
        );
    }
}
