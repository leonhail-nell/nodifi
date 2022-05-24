<?php

namespace App\Nodifi\Lixi\Resources\Concerns;

use App\Nodifi\Lixi\Enum\Contracts\AnnualisedFrequency;

trait NormalisesPaymentFrequency
{
    public function toMonthly(?AnnualisedFrequency $frequency, ?float $amount): float
    {
        if (is_null($frequency) || is_null($amount)) {
            return 0.00;
        }

        return round(bcdiv(bcmul($amount, $frequency->annualMultiplier(), 3), 12, 3), 2);
    }
}
