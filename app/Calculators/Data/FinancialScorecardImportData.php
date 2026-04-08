<?php

declare(strict_types=1);

namespace App\Calculators\Data;

use App\Calculators\Enums\FinancialScorecardImportCategory;
use App\Nodifi\Money\Money;

final readonly class FinancialScorecardImportData
{
    public function __construct(
        public string $year,
        public FinancialScorecardImportCategory $category,
        public Money $value,
    ) {}

    public static function fromApplyFinancialScorecardInputRequest(array $payload): self
    {
        return new self(
            year: (string) $payload['year'],
            category: FinancialScorecardImportCategory::from($payload['scorecardCategory']),
            value: new Money($payload['value']),
        );
    }
}
