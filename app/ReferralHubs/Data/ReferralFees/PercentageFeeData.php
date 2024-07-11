<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data\ReferralFees;

use App\Data\Data;
use App\Nodifi\Money\Money;

class PercentageFeeData extends Data
{
    public function __construct(
        public readonly float $amount,
        public readonly ?Money $maximum = null,
    ) {
    }
}
