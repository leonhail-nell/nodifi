<?php

declare(strict_types=1);

namespace App\Ai\Data\FinancialDocumentReader;

use App\Ai\Data\ScorecardCategoriesMapper\MappedScorecardYearData;
use Illuminate\Support\Collection;

final readonly class FinancialYearData
{
    /**
     * @param  \Illuminate\Support\Collection<int, \App\Ai\Data\FinancialDocumentReader\FinancialCategoryData>  $categories
     */
    public function __construct(
        public string $year,
        public Collection $categories,
    ) {}

    public static function fromFinancialDocumentReaderResponse(array $data): self
    {
        return new self(
            year: $data['Year'],
            categories: collect($data['Categories'])
                ->map(FinancialCategoryData::fromFinancialDocumentReaderResponse(...)),
        );
    }

    public static function fromFinancialDocumentToScorecardCategoriesMapperResponse(array $data): self
    {
        return new self(
            year: $data['year'],
            categories: collect($data['categories'])
                ->map(FinancialCategoryData::fromFinancialDocumentToScorecardCategoriesMapperResponse(...)),
        );
    }

    public function withScorecardCategories(MappedScorecardYearData $data): self
    {
        return new self(
            year: $this->year,
            categories: $this->categories->map(
                fn ($category) => $category->withScorecardCategories($data)
            ),
        );
    }

    public function toScorecardCategoriesMapperInput(): array
    {
        return [
            'year' => $this->year,
            'categories' => $this
                ->categories
                ->map(fn ($category) => $category->toScorecardCategoriesMapperInput()),
        ];
    }
}
