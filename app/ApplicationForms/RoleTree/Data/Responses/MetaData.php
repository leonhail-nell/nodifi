<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Data\Responses;

use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Loan;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\ApplicationType;
use Spatie\TypeScriptTransformer\Attributes\Optional;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class MetaData extends Data
{
    public function __construct(
        public string $purpose,
        public string $consolidatedGroupName,
        public string $financialScorecardId,
        #[Optional]
        public ?ApplicationType $applicationType,
        public bool $isRootNode = false,
    ) {}

    public static function fromPart(Part $part): self
    {
        return new self(
            purpose: $part->metadata->purpose ?? '',
            consolidatedGroupName: $part->metadata->consolidatedGroupName ?? '',
            financialScorecardId: $part->child instanceof Person || $part->child instanceof Business
                ? $part->child->financialScorecard()->id ?? ''
                : '',
            applicationType: ApplicationType::tryFrom($part->application->applicationType()),
            isRootNode: $part->parent instanceof Loan,
        );
    }
}
