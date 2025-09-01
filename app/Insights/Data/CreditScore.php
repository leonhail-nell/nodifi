<?php

declare(strict_types=1);

namespace App\Insights\Data;

use App\Data\Data;
use App\Enums\CreditScoreType;

final class CreditScore extends Data
{
    public function __construct(
        public CreditScoreType $type,
        public int $score,
    ) {}
}
