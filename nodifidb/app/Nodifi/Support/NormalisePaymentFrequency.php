<?php

namespace App\Nodifi\Support;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Contracts\AnnualisedFrequency;

class NormalisePaymentFrequency
{
    use Makeable;

    private ?float $amount;

    private ?AnnualisedFrequency $frequency;

    public function __construct(?AnnualisedFrequency $frequency = null, ?float $amount = null)
    {
        $this->amount = $amount;
        $this->frequency = $frequency;
    }

    public function toMonthly(): float
    {
        if (is_null($this->frequency) || is_null($this->amount)) {
            return 0.00;
        }

        return round(bcdiv($this->toAnnual(), 12, 3), 2);
    }

    public function toAnnual(): float
    {
        if (is_null($this->frequency) || is_null($this->amount)) {
            return 0.00;
        }

        return round(bcmul($this->amount, $this->frequency->annualMultiplier(), 3), 2);
    }
}
