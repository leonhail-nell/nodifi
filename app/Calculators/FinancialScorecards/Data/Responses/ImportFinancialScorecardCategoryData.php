<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data\Responses;

use App\Ai\Data\FinancialDocumentReader\FinancialCategoryData;
use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ImportFinancialScorecardCategoryData extends Data
{
    public function __construct(
        public readonly string $title,
        /** @var \App\Calculators\FinancialScorecards\Data\Responses\ImportFinancialScorecardCategoryData[]|null $categories */
        public readonly ?array $categories,
        /** @var \App\Calculators\FinancialScorecards\Data\Responses\ImportFinancialScorecardValueData[] $values */
        public readonly array $values,
    ) {}

    public static function fromFinancialCategoryData(FinancialCategoryData $data): self
    {
        return new self(
            title: $data->title,
            categories: $data->categories?->map(self::fromFinancialCategoryData(...))->all(),
            values: $data->values->map(ImportFinancialScorecardValueData::fromFinancialValueData(...))->all(),
        );
    }
}
