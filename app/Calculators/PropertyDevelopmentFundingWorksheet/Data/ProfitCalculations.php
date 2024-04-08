<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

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
