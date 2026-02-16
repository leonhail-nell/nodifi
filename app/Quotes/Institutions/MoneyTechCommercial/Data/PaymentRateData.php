<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\MoneyTechCommercial\Data;

final readonly class PaymentRateData
{
    public function __construct(
        public float $baseRate,
        public float $customerRate,
    ) {}
}
