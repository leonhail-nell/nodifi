<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data\Responses;

use App\Ai\Data\FinancialDocumentReader\FinancialYearData;
use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ImportFinancialScorecardYearData extends Data
{
    public function __construct(
        public readonly string $year,
        /** @param  \App\Calculators\FinancialScorecards\Data\Responses\ImportFinancialScorecardCategoryData[]  $categories */
        public readonly array $categories,
    ) {}

    public static function fromFinancialYearData(FinancialYearData $data): self
    {
        return new self(
            year: $data->year,
            categories: $data->categories->map(ImportFinancialScorecardCategoryData::fromFinancialCategoryData(...))->all(),
        );
    }
}
