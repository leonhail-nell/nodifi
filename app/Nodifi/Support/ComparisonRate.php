<?php

namespace App\Nodifi\Support;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Money\Money;

class ComparisonRate
{
    use Makeable;

    public function __construct(
        private int $termInMonths,
        private Money $monthlyPayment,
        private Money $loanAmount,
        private float $balloon = 0,
    ) {
    }

    public function toFloat(): float
    {
        return round(ProxyHelpers::RATE(
            $this->termInMonths,
            $this->monthlyPayment->toFloat(),
            $this->loanAmount->toFloat(),
            $this->balloon
        ) * 12 * 100, 2);
    }
}
