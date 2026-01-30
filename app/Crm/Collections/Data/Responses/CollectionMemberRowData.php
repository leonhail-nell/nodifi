<?php

declare(strict_types=1);

namespace App\Crm\Collections\Data\Responses;

use App\Crm\Enums\EntityType;
use App\Data\Data;
use App\Models\Crm\Individual;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class CollectionMemberRowData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly EntityType $contactType,
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            id: $individual->id,
            name: $individual->display_name,
            contactType: EntityType::Individual,
        );
    }
}
