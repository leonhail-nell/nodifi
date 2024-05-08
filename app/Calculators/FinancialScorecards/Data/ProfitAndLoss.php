<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

class ProfitAndLoss extends Data
{
    public Money $grossMargin;

    public function __construct(
        public Money $operatingRevenue,
        public Money $costOfGoodsSold,
        public Money $netProfitBeforeTax,
    ) {
        $this->grossMargin = $netProfitBeforeTax->minus($costOfGoodsSold);
    }
}
