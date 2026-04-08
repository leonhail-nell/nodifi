<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data\Responses;

use App\Ai\Data\FinancialDocumentReader\FinancialValueData;
use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ImportFinancialScorecardValueData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $title,
        public readonly float $value,
        /** @var string[] $scorecardCategories */
        public readonly array $scorecardCategories,
    ) {}

    public static function fromFinancialValueData(FinancialValueData $data): self
    {
        return new self(
            id: $data->id,
            title: $data->title,
            value: $data->value,
            scorecardCategories: $data->scorecardCategories->all(),
        );
    }
}
