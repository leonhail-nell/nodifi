<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Data\Responses;

use App\Data\Data;
use App\Models\Application\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use Spatie\TypeScriptTransformer\Attributes\Optional;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class MetaData extends Data
{
    public function __construct(
        public string $purpose,
        public string $consolidatedGroupName,
        #[Optional]
        public ?ApplicationType $applicationType,
    ) {}

    public static function fromPart(Part $part): self
    {
        return new static(
            purpose: $part->metadata?->purpose ?? '',
            consolidatedGroupName: $part->metadata?->consolidatedGroupName ?? '',
            applicationType: ApplicationType::tryFrom($part->application->applicationType()),
        );
    }
}
