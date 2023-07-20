<?php

namespace App\Nodifi\Serviceability\Calculator\Hems\Scales;

use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class Scaling extends Lookup
{
    public function applicable(): bool
    {
        return $this->combinedNetIncome->isGreaterThanOrEqualTo(Money::make(Arr::get($this->criteria, 'minimum')))
            && $this->combinedNetIncome->isLessThanOrEqualTo(Money::make(Arr::get($this->criteria, 'maximum')));
    }
}
