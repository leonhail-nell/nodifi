<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Data;

use App\Nodifi\Money\Money;

final readonly class PipelineAggregateResult
{
    public function __construct(
        public string $brokerId,
        public string $brokerName,
        public Money $originationFee,
        public Money $lenderRebate,
        public Money $brokerage,
        public Money $totalCommission,
        public int $records,
    ) {}
}
