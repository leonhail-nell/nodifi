<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Data;

use App\Nodifi\Money\Money;

final readonly class PipelineIntroducerAggregateResult
{
    public function __construct(
        public string $introducerId,
        public string $introducerName,
        public Money $totalCommission,
        public ?Money $partnerSplits,
        public ?Money $netCommission,
        public int $records,
    ) {}
}
