<?php

declare(strict_types=1);

namespace App\Ai\Data\ScorecardCategoriesMapper;

use Illuminate\Support\Collection;

final readonly class MappedScorecardOutputCategoryData
{
    /**
     * @param  \Illuminate\Support\Collection<int, \App\Ai\Data\ScorecardCategoriesMapper\MappedScorecardInputCategoryData>  $inputCategories
     */
    public function __construct(
        public string $title,
        public Collection $inputCategories,
    ) {}

    public static function fromScorecardCategoriesMapperResponse(array $data): self
    {
        return new self(
            title: $data['Title'],
            inputCategories: collect($data['Input Categories'])
                ->map(MappedScorecardInputCategoryData::fromScorecardCategoriesMapperResponse(...)),
        );
    }
}
