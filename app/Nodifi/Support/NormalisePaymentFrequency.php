<?php

declare(strict_types=1);

namespace App\Nodifi\Support;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Contracts\AnnualisedFrequency;
use App\Nodifi\Money\Money;

/**
 * @method static self make(\App\Nodifi\Contracts\AnnualisedFrequency|null $frequency, \App\Nodifi\Money\Money|float|null $amount)
 */
class NormalisePaymentFrequency
{
    use Makeable;

    private float $amount;

    public function __construct(
        private ?AnnualisedFrequency $frequency = null,
        Money|float|null $amount = 0.0,
    ) {
        $this->amount = match (true) {
            $amount instanceof Money => $amount->toFloat(),
            is_null($amount) => 0.00,
            default => $amount,
        };
    }

    public function toMonthly(): float
    {
        if (is_null($this->frequency)) {
            return 0.00;
        }

        return round((float) bcdiv((string) $this->toAnnual(), '12', 3), 2);
    }

    public function toWeekly(): float
    {
        if (is_null($this->frequency)) {
            return 0.00;
        }

        return round((float) bcdiv((string) $this->toAnnual(), '52', 3), 2);
    }

    public function toFortnightly(): float
    {
        if (is_null($this->frequency)) {
            return 0.00;
        }

        return round((float) bcdiv((string) $this->toAnnual(), '26', 3), 2);
    }

    public function toAnnual(): float
    {
        if (is_null($this->frequency)) {
            return 0.00;
        }

        return round((float) bcmul((string) $this->amount, (string) $this->frequency->annualMultiplier(), 3), 2);
    }

    public function toQuarterly(): float
    {
        if (is_null($this->frequency)) {
            return 0.00;
        }

        return round((float) bcdiv((string) $this->toAnnual(), '4', 3), 2);
    }

    public function toHalfYearly(): float
    {
        if (is_null($this->frequency)) {
            return 0.00;
        }

        return round((float) bcdiv((string) $this->toAnnual(), '2', 3), 2);
    }

    public function toDaily(): float
    {
        if (is_null($this->frequency)) {
            return 0.00;
        }

        return round((float) bcdiv((string) $this->toAnnual(), '365', 3), 2);
    }

    public function toStructured(): float
    {
        return $this->toMonthly();
    }
}
