<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\MoneyTechCommercial\Data;

final readonly class RatePercentageSummaryData
{
    public function __construct(
        public float $lenderRate,
        public float $nafIncBrokerage,
        public float $payment,
        public float $customerRate,
    ) {}
}
