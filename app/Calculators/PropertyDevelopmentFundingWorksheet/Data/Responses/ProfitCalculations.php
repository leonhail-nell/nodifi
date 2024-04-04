<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheet\Data\Responses;

use App\Data\Data;
use App\Nodifi\Money\Money;

class ProfitCalculations extends Data
{
    public function __construct(
        public Money $grossRealisableValue,
        public Money $sellingCosts,
        public Money $nettRealisationAmount,
        public Money $returnOnTDC,
        public Money $returnOnEquity,
        public Money $projectProfit,
        public Money $totalDebt,
        public Money $totalDevelopmentCostsExcluding,
        public Money $breakevenSalePrice,
        public Money $debtCover,
        public Money $loanToDevelopmentCostRatio,
        public Money $lvr,
        public int $propertiesCount,
    ) {
    }
}
