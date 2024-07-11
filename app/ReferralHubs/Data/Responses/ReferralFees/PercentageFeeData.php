<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data\Responses\ReferralFees;

use App\Data\Data;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees as Persisted;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PercentageFeeData extends Data
{
    public function __construct(
        public readonly float $amount,
        public readonly ?Money $maximum = null,
    ) {
    }

    public static function fromPercentageFee(Persisted\PercentageFeeData $fee): static
    {
        return new static(
            amount: $fee->amount,
            maximum: $fee->maximum,
        );
    }
}
