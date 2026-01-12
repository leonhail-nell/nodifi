<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Crm\Enum\EntityType;
use App\Data\Data;
use App\Models\Application\Part;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\PartTree\Concerns\InteractsWithPartTree;
use App\Nodifi\Support\PartTree\Enums\CyclicDependencyStrategy;
use App\Nodifi\Support\PartTree\PartGroup;
use App\Nodifi\Support\PartTree\PartTree;
use App\Values\Abn;
use App\Values\Acn;
use InvalidArgumentException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class TreeData extends Data
{
    use InteractsWithPartTree;

    public function __construct(
        public string $edgeId,
        public string $nodeId,
        public EntityType $entityType,
        public string $titlePrefix,
        public string $title,
        public string $titleSuffix,
        /** @var string[] */
        public array $subtitles = [],
        /** @var self[] */
        public array $children = [],
    ) {}

    public static function fromOrganisationAsEntityStructure(Organisation $organisation): self
    {
        $tree = PartTree::make($organisation)
            ->withCyclicDependencyStrategy(CyclicDependencyStrategy::Stop)
            ->withTraversalOfParts(PartGroup::entityStructure());

        return new self(
            edgeId: '',
            nodeId: $organisation->id,
            entityType: EntityType::Organisation,
            titlePrefix: '',
            title: $organisation->display_name,
            titleSuffix: 'This Contact',
            subtitles: self::subtitles($organisation),
            children: $tree->mapAndReduce(
                mapFn: fn ($part) => self::fromPart($part),
                reduceFn: fn ($dto, $child) => $dto->withChildren([
                    ...$dto->children,
                    ...filled($child) ? [$child] : [],
                ])
            )->all()
        );
    }

    public static function fromConnectedOrganisation(Part $part): self
    {
        $entity = $part->parent;

        throw_unless(
            $entity instanceof Organisation,
            new InvalidArgumentException(sprintf('Part `%s` must have a valid parent.', $part->id)),
        );

        return new self(
            edgeId: $part->id,
            nodeId: $entity->id,
            entityType: EntityType::Organisation,
            titlePrefix: sprintf('%s of', Kinds\Part::from($part->kind_id ?: '')->label),
            title: $entity->display_name,
            titleSuffix: '',
            subtitles: self::subtitles($entity),
            children: [],
        );
    }

    public static function fromRelatedEntity(Part $part): self
    {
        $entity = $part->parent;

        throw_unless(
            $entity instanceof Organisation || $entity instanceof Individual,
            new InvalidArgumentException(sprintf('Part `%s` must have a valid parent.', $part->id)),
        );

        return new self(
            edgeId: $part->id,
            nodeId: $entity->id,
            entityType: EntityType::fromModel($entity),
            titlePrefix: sprintf('%s for', Kinds\Part::from($part->kind_id ?: '')->label),
            title: $entity->display_name,
            titleSuffix: '',
            subtitles: self::subtitles($entity),
            children: $entity
                ->childParts
                ->filter(fn ($part) => $part->hasKind(...PartGroup::primaryContacts()))
                ->filter(fn ($part) => $part->child instanceof Individual && $part->priority === 1)
                ->map(fn ($part) => TreeData::fromPart($part))
                ->values()
                ->all(),
        );
    }

    public static function fromProfessionalContact(Part $part): self
    {
        $entity = $part->child;

        throw_unless(
            $entity instanceof Organisation || $entity instanceof Individual,
            new InvalidArgumentException(sprintf('Part `%s` must have a valid child.', $part->id)),
        );

        return new self(
            edgeId: $part->id,
            nodeId: $entity->id,
            entityType: EntityType::fromModel($entity),
            titlePrefix: '',
            title: $entity->display_name,
            titleSuffix: Kinds\Part::from($part->kind_id ?: '')->label,
            subtitles: self::subtitles($entity),
            children: self::childPartsForModel($entity)
                ->filter(fn ($child) => $child->hasKind(
                    ...PartGroup::primaryContacts(),
                    ...PartGroup::professionalContacts(),
                ))
                ->filter(fn ($child) => $child->child instanceof Individual)
                ->filter(fn ($child) => $child->priority === 1 || in_array($child->child?->id, $part->metadata->keyIndividuals))
                ->map(fn ($child) => TreeData::fromPart($child))
                ->values()
                ->all(),
        );
    }

    private static function fromPart(Part $part): self
    {
        $entity = $part->child;

        throw_unless(
            $entity instanceof Organisation || $entity instanceof Individual,
            new InvalidArgumentException(sprintf('Part `%s` must have a valid child.', $part->id)),
        );

        return new self(
            edgeId: $part->id,
            nodeId: $entity->id,
            entityType: EntityType::fromModel($entity),
            titlePrefix: '',
            title: $entity->display_name,
            titleSuffix: match (true) {
                $part->isKeyContact() && $part->priority === 1 => 'Primary Contact',
                default => Kinds\Part::from($part->kind_id ?: '')->label,
            },
            subtitles: self::subtitles($entity),
        );
    }

    private static function subtitles(Individual|Organisation $entity): array
    {
        return match (true) {
            $entity instanceof Individual => self::subtitlesForIndividual($entity),
            $entity instanceof Organisation => self::subtitlesForOrganisation($entity),
        };
    }

    private static function subtitlesForOrganisation(Organisation $organisation): array
    {
        return collect([
            $organisation->display_type,
        ])
            ->pushWhen(filled($abn = $organisation->abn), sprintf('ABN %s', filled($abn) ? new Abn($abn)->toString(true) : ''))
            ->pushWhen(filled($acn = $organisation->acn), sprintf('ACN %s', filled($acn) ? new Acn($acn)->toString(true) : ''))
            ->all();
    }

    private static function subtitlesForIndividual(Individual $individual): array
    {
        return collect([])
            ->pushWhen(filled($individual->phone), $individual->phone?->formatted())
            ->pushWhen(filled($individual->email), $individual->email)
            ->all();
    }

    private function withChildren(array $children): self
    {
        return new self(
            edgeId: $this->edgeId,
            nodeId: $this->nodeId,
            entityType: $this->entityType,
            titlePrefix: $this->titlePrefix,
            title: $this->title,
            titleSuffix: $this->titleSuffix,
            subtitles: $this->subtitles,
            children: $children,
        );
    }
}
