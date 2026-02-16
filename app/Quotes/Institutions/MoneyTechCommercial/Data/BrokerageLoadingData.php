<?php

declare(strict_types=1);

namespace App\Quotes\Institutions\MoneyTechCommercial\Data;

use Illuminate\Support\Collection;

final readonly class BrokerageLoadingData
{
    public function __construct(
        public float $lenderRate,
        public float $maxEarnNetGst,
        public float $maxEarnNaf,
        public float $maxEarnPayment,
        public float $maxCustomerRate,
    ) {}

    public static function fromBrokerageLoadingTable(Collection $brokerageLoadingTable, float $rate): self
    {
        return $brokerageLoadingTable
            ->firstWhere('maxCustomerRate', $rate);
    }
}
