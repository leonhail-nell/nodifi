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

        return round(bcdiv($this->toAnnual($frequency, $amount), 12, 3), 2);
    }

    public function toAnnual(?AnnualisedFrequency $frequency, ?float $amount): float
    {
        if (is_null($frequency) || is_null($amount)) {
            return 0.00;
        }

        return round(bcmul($amount, $frequency->annualMultiplier(), 3), 2);
    }
}
