<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Crm\Deals\Enum\RelatedContactType;
use App\Data\Data;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Models\Crm\RelatedContact;
use RuntimeException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class RelatedContactData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $relatedContactId,
        public readonly RelatedContactType $relatedContactType,
        /** @var \App\Crm\Deals\Data\Responses\IndividualData|\App\Crm\Deals\Data\Responses\OrganisationData $relatedContact */
        public readonly Data $relatedContact,
        /** @var \App\Crm\Deals\Enum\DealRole[] $dealRoles */
        public readonly array $dealRoles = [],
    ) {}

    public static function fromRelatedContact(RelatedContact $relatedContact): self
    {
        return match (true) {
            filled($relatedContact->individual) => self::fromRelatedContactAndIndividual($relatedContact, $relatedContact->individual),
            filled($relatedContact->organisation) => self::fromRelatedContactAndOrganisation($relatedContact, $relatedContact->organisation),
            default => throw new RuntimeException('Related contact has no associated individual or organisation.')
        };
    }

    private static function fromRelatedContactAndIndividual(RelatedContact $relatedContact, Individual $individual): self
    {
        return new self(
            id: $relatedContact->id,
            relatedContactId: $individual->id,
            relatedContactType: RelatedContactType::Individual,
            relatedContact: IndividualData::fromIndividual($individual),
            dealRoles: $relatedContact->roles->toArray(),
        );
    }

    private static function fromRelatedContactAndOrganisation(RelatedContact $relatedContact, Organisation $organisation): self
    {
        return new self(
            id: $relatedContact->id,
            relatedContactId: $organisation->id,
            relatedContactType: RelatedContactType::Organisation,
            relatedContact: OrganisationData::fromOrganisation($organisation),
            dealRoles: $relatedContact->roles->toArray(),
        );
    }
}
