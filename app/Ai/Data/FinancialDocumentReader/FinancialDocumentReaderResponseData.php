<?php

declare(strict_types=1);

namespace App\Ai\Data\FinancialDocumentReader;

use App\Ai\Concerns\StructuredResponses;
use App\Ai\Data\ScorecardCategoriesMapper\MappedScorecardCategoriesResponseData;
use Illuminate\Support\Collection;
use Laravel\Ai\Responses\AgentResponse;

final readonly class FinancialDocumentReaderResponseData
{
    use StructuredResponses;

    /**
     * @param  \Illuminate\Support\Collection<int, \App\Ai\Data\FinancialDocumentReader\FinancialYearData>  $years
     */
    public function __construct(
        public Collection $years,
    ) {}

    public static function fromFinancialDocumentReaderResponse(AgentResponse $response): self
    {
        $data = self::structuredResponse($response);

        return new self(
            years: collect($data['Data'])
                ->map(FinancialYearData::fromFinancialDocumentReaderResponse(...)),
        );
    }

    public static function fromFinancialDocumentToScorecardCategoriesMapperResponse(AgentResponse $response): self
    {
        $data = self::structuredResponse($response);

        return new self(
            years: collect($data['years'])
                ->map(FinancialYearData::fromFinancialDocumentToScorecardCategoriesMapperResponse(...)),
        );
    }

    public function withScoreardCategories(MappedScorecardCategoriesResponseData $data): self
    {
        return new self(
            years: $this->years->map(function ($year) use ($data) {
                $mappedYear = $data->data->first(fn ($category) => $category->year === $year->year);

                return is_null($mappedYear) ? $year : $year->withScorecardCategories($mappedYear);
            })
        );
    }

    public function toScorecardCategoriesMapperInput(): array
    {
        return [
            'years' => $this->years->map(fn ($year) => $year->toScorecardCategoriesMapperInput()),
        ];
    }
}
