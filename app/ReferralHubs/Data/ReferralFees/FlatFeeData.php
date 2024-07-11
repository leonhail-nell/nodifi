<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data\ReferralFees;

use App\Data\Data;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Exceptions\InvalidFlatFee;

class FlatFeeData extends Data
{
    public function __construct(
        public readonly Money $minimumNaf,
        public readonly Money $feePaid,
        public readonly ?Money $maximumNaf = null,
    ) {
        throw_unless(
            is_null($maximumNaf) || $maximumNaf->isGreaterThan($minimumNaf),
            InvalidFlatFee::invalidMaximumValue()
        );
    }

    public function hasUpperLimit(): bool
    {
        return is_null($this->maximumNaf);
    }
}
