<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Crm\Concerns\GeneratesSubtitles;
use App\Crm\Data\Responses\TreeData;
use App\Crm\Enums\EntityType;
use App\Data\Data;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\PartTree\Concerns\InteractsWithPartTree;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ApplicableRelationshipData extends Data
{
    use GeneratesSubtitles, InteractsWithPartTree;

    public function __construct(
        public string $id,
        public string $title,
        /** @var string[] */
        public array $subtitles,
        /** @var string[] */
        public array $roles,
        public EntityType $entityType,
        public ?Kinds\Business $businessKind,
        /** @var \App\Crm\Data\Responses\TreeData[] */
        public array $applicableIndividuals = [],
        /** @var \App\Crm\Data\Responses\TreeData[] */
        public array $applicableOrganisations = [],
    ) {}

    public static function fromOrganisation(Organisation $organisation): self
    {
        return new self(
            id: $organisation->id,
            title: $organisation->display_name,
            subtitles: self::subtitles($organisation),
            roles: [],
            entityType: EntityType::Organisation,
            businessKind: Kinds\Business::from($organisation->kind_id ?: ''),
            applicableIndividuals: self::childPartsForModel($organisation)
                ->filter(fn ($child) => $child->child instanceof Individual && $child->isKeyContact())
                ->reject(fn ($child) => $child->priority === 1)
                ->map(TreeData::fromProfessionalContact(...))
                ->values()
                ->all(),
        );
    }

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            id: $individual->id,
            title: $individual->display_name,
            subtitles: self::subtitles($individual),
            roles: [],
            entityType: EntityType::Individual,
            businessKind: null,
            applicableOrganisations: self::parentPartsForModel($individual)
                ->filter(fn ($child) => $child->parent instanceof Organisation)
                ->map(TreeData::fromConnectedOrganisation(...))
                ->values()
                ->all(),
        );
    }
}
