<?php

declare(strict_types=1);

namespace App\Ai\Data\FinancialDocumentReader;

use App\Ai\Data\ScorecardCategoriesMapper\MappedScorecardYearData;
use Illuminate\Support\Collection;

final readonly class FinancialCategoryData
{
    /**
     * @param  \Illuminate\Support\Collection<int, \App\Ai\Data\FinancialDocumentReader\FinancialCategoryData>|null  $categories
     * @param  \Illuminate\Support\Collection<int, \App\Ai\Data\FinancialDocumentReader\FinancialValueData>  $values
     */
    public function __construct(
        public string $title,
        public ?Collection $categories,
        public Collection $values,
    ) {}

    public static function fromFinancialDocumentReaderResponse(array $data): self
    {
        return new self(
            title: $data['Title'],
            categories: isset($data['Categories'])
                ? collect($data['Categories'])
                    ->map(self::fromFinancialDocumentReaderResponse(...))
                : null,
            values: collect($data['Values'])
                ->map(FinancialValueData::fromFinancialDocumentReaderResponse(...)),
        );
    }

    public static function fromFinancialDocumentToScorecardCategoriesMapperResponse(array $data): self
    {
        return new self(
            title: $data['title'],
            categories: collect($data['categories'] ?? null)
                ->map(self::fromFinancialDocumentToScorecardCategoriesMapperResponse(...)),
            values: collect($data['values'])
                ->map(FinancialValueData::fromFinancialDocumentToScorecardCategoriesMapperResponse(...)),
        );
    }

    public function withScorecardCategories(MappedScorecardYearData $data): self
    {
        return new self(
            title: $this->title,
            categories: is_null($this->categories) ? null : $this->categories->map(
                fn ($category) => $category->withScorecardCategories($data)
            ),
            values: $this->values->map(
                fn ($category) => $category->withScorecardCategories($data)
            ),
        );
    }

    public function toScorecardCategoriesMapperInput(): array
    {
        return [
            'title' => $this->title,
            'categories' => is_null($this->categories) ? null : $this
                ->categories
                ->map(fn ($category) => $category->toScorecardCategoriesMapperInput()),
            'values' => $this
                ->values
                ->map(fn ($value) => $value->toScorecardCategoriesMapperInput()),
        ];
    }
}
