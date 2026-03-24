<?php

declare(strict_types=1);

namespace App\Ai\Data\ScorecardCategoriesMapper;

use Illuminate\Support\Collection;

final readonly class MappedScorecardYearData
{
    /**
     * @param  \Illuminate\Support\Collection<int, \App\Ai\Data\ScorecardCategoriesMapper\MappedScorecardOutputCategoryData>  $outputCategories
     */
    public function __construct(
        public string $year,
        public Collection $outputCategories,
    ) {}

    public static function fromScorecardCategoriesMapperResponse(array $data): self
    {
        return new self(
            year: $data['Year'],
            outputCategories: collect($data['Output Categories'])
                ->map(MappedScorecardOutputCategoryData::fromScorecardCategoriesMapperResponse(...)),
        );
    }
}
