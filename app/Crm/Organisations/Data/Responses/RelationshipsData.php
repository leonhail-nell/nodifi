<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Organisation;
use App\Nodifi\Support\PartTree\PartGroup;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class RelationshipsData extends Data
{
    public function __construct(
        /** @var \App\Crm\Organisations\Data\Responses\TreeData[] $connectedOrganisations */
        public array $connectedOrganisations,
        /** @var \App\Crm\Organisations\Data\Responses\TreeData[] $relatedEntities */
        public array $relatedEntities,
        /** @var \App\Crm\Organisations\Data\Responses\TreeData[] $professionalContacts */
        public array $professionalContacts,
    ) {}

    public static function fromOrganisation(Organisation $organisation): self
    {
        return new self(
            connectedOrganisations: $organisation
                ->parentParts
                ->filter(fn ($part) => in_array($part->kind_id, PartGroup::connectedOrganisations()))
                ->filter(fn ($part) => $part->parent instanceof Organisation)
                ->map(fn ($part) => TreeData::fromConnectedOrganisation($part))
                ->values()
                ->all(),
            relatedEntities: $organisation
                ->parentParts
                ->filter(fn ($part) => in_array($part->kind_id, PartGroup::relatedEntities()))
                ->map(fn ($part) => TreeData::fromRelatedEntity($part))
                ->values()
                ->all(),
            professionalContacts: $organisation
                ->childParts
                ->filter(fn ($part) => in_array($part->kind_id, PartGroup::professionalContacts()))
                ->filter(fn ($part) => $part->child instanceof Organisation)
                ->map(fn ($part) => TreeData::fromProfessionalContact($part))
                ->values()
                ->all(),
        );
    }
}
