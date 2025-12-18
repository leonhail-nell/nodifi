<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Models\Crm\RelatedContact;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class RelatedContactRowData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        /** @var \App\Crm\Deals\Enum\DealRole[] $roles */
        public readonly array $roles,
        public readonly ?string $phone,
        public readonly ?string $email,
    ) {}

    public static function fromRelatedContact(RelatedContact $relatedContact): self
    {
        return new self(
            id: $relatedContact->id,
            name: $relatedContact->contact->display_name,
            roles: $relatedContact->roles->toArray(),
            phone: $relatedContact->phone?->value(),
            email: $relatedContact->email,
        );
    }
}
