<?php

namespace App\Nodifi\Lixi\Resources\Concerns;

use App\Nodifi\Lixi\Enum\Contracts\AnnualisedFrequency;

trait NormalisesPaymentFrequency
{
    public function toMonthly(AnnualisedFrequency $frequency, float $amount): float
    {
        return round(bcdiv(bcmul($amount, $frequency->annualMultiplier(), 3), 12, 3), 2);
    }
}
