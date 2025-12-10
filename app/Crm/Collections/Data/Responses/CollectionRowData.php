<?php

declare(strict_types=1);

namespace App\Crm\Collections\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Collection;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class CollectionRowData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $primaryContact,
        public readonly int $deals,
        public readonly ?CarbonInterface $createdAt,
        public readonly ?CarbonInterface $updatedAt,
        public readonly bool $isArchived,
    ) {}

    public static function fromCollection(Collection $collection): self
    {
        return new self(
            id: $collection->id,
            name: $collection->name,
            // TODO: Confirm with Steve how primary contacts work
            primaryContact: '',
            deals: $collection->totalWonLoans(),
            createdAt: $collection->created_at,
            updatedAt: $collection->updated_at,
            isArchived: $collection->is_archived,
        );
    }
}
