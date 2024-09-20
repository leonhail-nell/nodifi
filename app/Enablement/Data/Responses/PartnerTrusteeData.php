<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Enablement\Enums\PartnerTrusteeType;
use App\Models\Application\Part;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PartnerTrusteeData extends Data
{
    public function __construct(
        public string $entityType,
        public string $name,
    ) {}

    public static function fromPart(Part $part): self
    {
        if ($part->isBusiness()) {
            return new self(
                entityType: PartnerTrusteeType::Company->value,
                name: $part->child->display_name,
            );
        }

        return new self(
            entityType: PartnerTrusteeType::Individual->value,
            name: $part->child->display_name,
        );
    }
}
