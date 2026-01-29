<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Individual;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class DuplicateData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $email,
        public readonly ?string $phone,
        /** @var string[] $roles */
        public readonly array $roles,
        public readonly ?CarbonInterface $createdAt,
        public readonly ?CarbonInterface $updatedAt,
        public readonly bool $isArchived,
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            id: $individual->id,
            name: $individual->display_name,
            email: $individual->email,
            phone: $individual->phone?->formatted(),
            roles: [],
            createdAt: $individual->created_at,
            updatedAt: $individual->updated_at,
            isArchived: $individual->is_archived,
        );
    }
}
