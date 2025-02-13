<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CollectedIncomeExpenseAdjustmentPeriod extends Data
{
    public function __construct(
        public string $year,
        public Money $amount,
    ) {}
}
