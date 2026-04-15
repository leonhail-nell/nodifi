<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Crm\Deals\Enum\DealRole;
use App\Data\Data;
use App\Models\Crm\RelatedContact;
use App\Nodifi\Enum\ApplicantType;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class RelatedContactRowData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly ApplicantType $partyType,
        public readonly string $name,
        /** @var DealRole[] $roles */
        public readonly array $roles,
        public readonly ?string $phone,
        public readonly ?string $email,
        public readonly RelatedContactData $relatedContact,
    ) {}

    public static function fromRelatedContact(RelatedContact $relatedContact): self
    {
        return new self(
            id: $relatedContact->id,
            partyType: filled($relatedContact->individual) ? ApplicantType::person() : ApplicantType::business(),
            name: $relatedContact->contact->display_name,
            roles: $relatedContact->roles->toArray(),
            phone: $relatedContact->phone?->value(),
            email: $relatedContact->email,
            relatedContact: RelatedContactData::fromRelatedContact($relatedContact)
        );
    }
}
