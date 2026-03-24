<?php

declare(strict_types=1);

namespace App\Ai\Data\ScorecardCategoriesMapper;

final readonly class MappedScorecardInputCategoryData
{
    public function __construct(
        public string $id,
        public string $title,
        public float $value,
    ) {}

    public static function fromScorecardCategoriesMapperResponse(array $data): self
    {
        return new self(
            id: $data['Id'],
            title: $data['Title'],
            value: $data['Value'],
        );
    }
}
