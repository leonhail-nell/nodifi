<?php

namespace App\Nodifi\Support;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Nodifi\Concerns\Makeable;

class ComparisonRate
{
    use Makeable;

    private int $termInMonths;

    private float $monthlyPayment;

    private float $loanAmount;

    private float $balloon;

    public function __construct(
        int $termInMonths,
        float $monthlyPayment,
        float $loanAmount,
        float $balloon = 0
    ) {
        $this->termInMonths = $termInMonths;
        $this->monthlyPayment = $monthlyPayment;
        $this->loanAmount = $loanAmount;
        $this->balloon = $balloon;
    }

    public function toFloat(): float
    {
        return round(ProxyHelpers::RATE(
            $this->termInMonths,
            $this->monthlyPayment,
            $this->loanAmount,
            $this->balloon
        ) * 12 * 100, 2);
    }
}
