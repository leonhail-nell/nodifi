<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\MoneyTechCommercial\Data;

final readonly class BrokeragePercentageSummaryData
{
    public function __construct(
        public float $maxBrokeragePercentage,
        public float $requestedPercentage,
        public float $actual,
        public float $brokerageExGst,
    ) {}
}
