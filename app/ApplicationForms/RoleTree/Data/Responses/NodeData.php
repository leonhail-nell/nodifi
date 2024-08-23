<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Data\PartMetaData;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use RuntimeException;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class NodeData extends Data
{
    public function __construct(
        public string $id,
        public KindData $kind,
        /** @var PersonEntityData|BusinessEntityData $entity */
        public Data $entity,
        #[DataCollectionOf(NodeData::class)]
        public DataCollection $children,
        public MetaData $meta,
    ) {}

    public static function fromPart(Part $part): self
    {
        $entity = match (true) {
            $part->child instanceof Person => PersonEntityData::from($part->child),
            $part->child instanceof Business => BusinessEntityData::from($part->child),
            default => throw new RuntimeException(sprintf(
                'Unsupported part in role tree: %s.',
                $part->child::class
            ))
        };

        return new static(
            id: (string) $part->id,
            kind: KindData::from($part->kind),
            entity: $entity,
            children: NodeData::collection($part->child->childParts),
            meta: MetaData::fromPart($part),
        );
    }

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(
            class_basename(static::class),
            function (PropertiesBuilder $builder) {
                $builder->body('id')->example('890435376814149632');
                $builder->body('kind')->schema(KindData::class);
                $builder->body('meta')->schema(PartMetaData::class)->optional();
            }
        );
    }
}
