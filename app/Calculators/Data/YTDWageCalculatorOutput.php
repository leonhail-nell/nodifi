<?php

declare(strict_types=1);

namespace App\Calculators\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;

class YTDWageCalculatorOutput extends Data
{
    public function __construct(
        public Money $amountPerCycle,
        public Money $annualisedAmount,
        public Money $ytdMonthly,
    ) {
    }
}
