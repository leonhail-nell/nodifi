<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\Part;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class DirectorBeneficialOwnerData extends Data
{
    public function __construct(
        public string $name,
        public string $address,
        public ?bool $ownsProperty,
    ) {}

    public static function fromPart(Part $part): self
    {
        if ($part->isDirector()) {
            return new self(
                name: $part->child->display_name,
                address: $part->child->current_address?->fullAddress() ?: '',
                ownsProperty: $part->child->ownsProperty(),
            );
        }

        return new self(
            name: $part->child->display_name,
            address: $part->child->current_address?->fullAddress() ?: '',
            ownsProperty: null,
        );
    }
}
