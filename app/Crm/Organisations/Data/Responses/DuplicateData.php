<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Organisation;
use DateTimeImmutable;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class DuplicateData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $abn,
        public string $acn,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public ?DateTimeImmutable $createdAt,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public ?DateTimeImmutable $updatedAt,
        public bool $isArchived,
        public bool $isStrict,
    ) {}

    public static function fromOrganisation(Organisation $organisation): self
    {
        return new self(
            id: $organisation->id,
            name: $organisation->display_name,
            abn: $organisation->abn ?: '',
            acn: $organisation->acn ?: '',
            createdAt: $organisation->created_at,
            updatedAt: $organisation->updated_at,
            isArchived: $organisation->isArchived(),
            isStrict: false,
        );
    }

    public function strict(): self
    {
        return new self(
            id: $this->id,
            name: $this->name,
            abn: $this->abn,
            acn: $this->acn,
            createdAt: $this->createdAt,
            updatedAt: $this->updatedAt,
            isArchived: $this->isArchived,
            isStrict: true,
        );
    }
}
