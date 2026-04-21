<?php

declare(strict_types=1);

namespace App\Calculators\Data;

use App\Calculators\Enums\FinancialScorecardImportCategory;
use App\Calculators\FinancialScorecards\Enums\DataType;
use App\Nodifi\Money\Money;

final readonly class FinancialScorecardImportData
{
    public function __construct(
        public string $year,
        public string $numberOfMonths,
        public DataType $dataType,
        public FinancialScorecardImportCategory $category,
        public Money $value,
    ) {}

    public static function fromApplyFinancialScorecardInputRequest(array $payload): self
    {
        return new self(
            year: (string) $payload['year'],
            numberOfMonths: (string) $payload['months'],
            dataType: DataType::from($payload['type']),
            category: FinancialScorecardImportCategory::from($payload['scorecardCategory']),
            value: new Money($payload['value']),
        );
    }

    public function isYear(string $year): bool
    {
        return $this->year === $year;
    }
}
