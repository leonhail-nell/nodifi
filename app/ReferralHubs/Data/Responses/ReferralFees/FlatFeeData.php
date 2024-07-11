<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data\Responses\ReferralFees;

use App\Data\Data;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees as Persisted;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FlatFeeData extends Data
{
    public function __construct(
        public readonly Money $minimumNaf,
        public readonly Money $feePaid,
        public readonly ?Money $maximumNaf = null,
    ) {
    }

    public static function fromFlatFee(Persisted\FlatFeeData $fee): static
    {
        return new static(
            minimumNaf: $fee->minimumNaf,
            feePaid: $fee->feePaid,
            maximumNaf: $fee->maximumNaf,
        );
    }
}
