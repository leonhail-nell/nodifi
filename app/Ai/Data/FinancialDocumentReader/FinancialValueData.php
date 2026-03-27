<?php

declare(strict_types=1);

namespace App\Ai\Data\FinancialDocumentReader;

use App\Ai\Data\ScorecardCategoriesMapper\MappedScorecardYearData;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final readonly class FinancialValueData
{
    /**
     * @param  \Illuminate\Support\Collection<int, string>  $scorecardCategories
     */
    public function __construct(
        public string $id,
        public string $title,
        public float $value,
        public Collection $scorecardCategories = new Collection(),
    ) {}

    public static function fromFinancialDocumentReaderResponse(array $data): self
    {
        return new self(
            id: (string) Str::uuid(),
            title: $data['Title'],
            value: $data['Value'],
        );
    }

    public static function fromFinancialDocumentToScorecardCategoriesMapperResponse(array $data): self
    {
        return new self(
            id: (string) Str::uuid(),
            title: $data['title'],
            value: $data['value'],
            scorecardCategories: collect($data['scorecardCategories']),
        );
    }

    public function withScorecardCategories(MappedScorecardYearData $data): self
    {
        return new self(
            id: $this->id,
            title: $this->title,
            value: $this->value,
            scorecardCategories: $data
                ->outputCategories
                ->filter(fn ($category) => $category->inputCategories->contains('id', $this->id))
                ->map->title
                ->values(),
        );
    }

    public function toScorecardCategoriesMapperInput(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'value' => $this->value,
        ];
    }
}
