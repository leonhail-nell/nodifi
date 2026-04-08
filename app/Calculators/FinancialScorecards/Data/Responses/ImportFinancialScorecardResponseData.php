<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data\Responses;

use App\Ai\Data\FinancialDocumentReader\FinancialDocumentReaderResponseData;
use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ImportFinancialScorecardResponseData extends Data
{
    public function __construct(
        /** @var \App\Calculators\FinancialScorecards\Data\Responses\ImportFinancialScorecardYearData[] $years */
        public readonly array $years,
    ) {}

    public static function fromFinancialDocumentReaderResponseData(FinancialDocumentReaderResponseData $data): self
    {
        return new self(
            years: $data->years->map(ImportFinancialScorecardYearData::fromFinancialYearData(...))->all(),
        );
    }
}
