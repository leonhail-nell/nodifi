<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Enablement\Enums\PartnerTrusteeType;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessPartData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public ?PartKind $kind,
        public ?string $entityType = null,
        public ?string $address = null,
        public ?bool $ownsProperty = null,
    ) {}

    public static function fromPart(Part $part): self
    {
        return match (true) {
            $part->isDirector() => new self(
                id: $part->id,
                name: $part->child->display_name,
                kind: $part->kind_type,
                address: $part->child->current_address?->fullAddress() ?: '',
                ownsProperty: $part->child->ownsProperty(),
            ),
            $part->isBeneficiary() => new self(
                id: $part->id,
                name: $part->child->display_name,
                kind: $part->kind_type,
                address: $part->child->current_address?->fullAddress() ?: '',
            ),
            $part->isBusiness() => new self(
                id: $part->id,
                entityType: PartnerTrusteeType::Company->value,
                name: $part->child->display_name,
                kind: $part->kind_type,
            ),
            default => new self(
                id: $part->id,
                entityType: PartnerTrusteeType::Individual->value,
                name: $part->child->display_name,
                kind: $part->kind_type,
            ),
        };
    }
}
