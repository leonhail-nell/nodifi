<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ProfitCalculations extends Data
{
    public function __construct(
        public Money $sellingCosts,
        public Money $netRealisationAmount,
        public float $returnOnTDC,
        public float $returnOnEquity,
        public Money $projectProfit,
        public Money $totalDebt,
        public Money $totalDevelopmentCostsExcluding,
        public Money $breakevenSalePrice,
        public float $debtCover,
        public float $loanToDevelopmentCostRatio,
        public float $lvr,
    ) {
    }
}
