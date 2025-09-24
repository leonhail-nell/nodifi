<?php

declare(strict_types=1);

namespace App\Insights\Data;

use App\Enums\CreditScoreType;

final class CreditScoreInsight extends Insight
{
    public function __construct(
        public CreditScoreType $type,
        public int $score,
    ) {}
}
