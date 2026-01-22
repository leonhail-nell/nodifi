<?php

declare(strict_types=1);

namespace App\Crm\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Support\PartTree\Concerns\InteractsWithPartTree;
use App\Nodifi\Support\PartTree\PartGroup;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class RelationshipsData extends Data
{
    use InteractsWithPartTree;

    public function __construct(
        /** @var \App\Crm\Data\Responses\TreeData[] */
        public array $connectedOrganisations,
        /** @var \App\Crm\Data\Responses\TreeData[] */
        public array $relatedEntities,
        /** @var \App\Crm\Data\Responses\TreeData[] */
        public array $professionalContacts,
    ) {}

    public static function fromOrganisation(Organisation $organisation): self
    {
        return new self(
            connectedOrganisations: self::parentPartsForModel($organisation)
                ->filter(fn ($part) => in_array($part->kind_id, PartGroup::connectedOrganisations()))
                ->filter(fn ($part) => $part->parent instanceof Organisation)
                ->map(fn ($part) => TreeData::fromConnectedOrganisation($part))
                ->values()
                ->all(),
            relatedEntities: self::parentPartsForModel($organisation)
                ->filter(fn ($part) => in_array($part->kind_id, PartGroup::relatedEntities()))
                ->map(fn ($part) => TreeData::fromRelatedEntity($part))
                ->values()
                ->all(),
            professionalContacts: self::childPartsForModel($organisation)
                ->filter(fn ($part) => in_array($part->kind_id, PartGroup::professionalContacts()))
                ->map(fn ($part) => TreeData::fromProfessionalContact($part))
                ->values()
                ->all(),
        );
    }

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            connectedOrganisations: self::parentPartsForModel($individual)
                ->filter(fn ($part) => in_array($part->kind_id, PartGroup::connectedOrganisations()))
                ->filter(fn ($part) => $part->parent instanceof Organisation)
                ->map(fn ($part) => TreeData::fromConnectedOrganisation($part))
                ->values()
                ->all(),
            relatedEntities: self::parentPartsForModel($individual)
                ->filter(fn ($part) => in_array($part->kind_id, PartGroup::relatedEntities()))
                ->map(fn ($part) => TreeData::fromRelatedEntity($part))
                ->values()
                ->all(),
            professionalContacts: self::childPartsForModel($individual)
                ->filter(fn ($part) => in_array($part->kind_id, PartGroup::professionalContacts()))
                ->map(fn ($part) => TreeData::fromProfessionalContact($part))
                ->values()
                ->all(),
        );
    }
}
