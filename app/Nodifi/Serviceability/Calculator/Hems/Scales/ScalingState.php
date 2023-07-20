<?php

namespace App\Nodifi\Serviceability\Calculator\Hems\Scales;

use App\Nodifi\Enum\Values\State;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class ScalingState extends Lookup
{
    public function applicable(): bool
    {
        return $this->combinedNetIncome->isGreaterThanOrEqualTo(Money::make(Arr::get($this->criteria, 'minimum')))
            && $this->combinedNetIncome->isLessThanOrEqualTo(Money::make(Arr::get($this->criteria, 'maximum')))
            && $this->state->equals(State::from(Arr::get($this->criteria, 'state')));
    }
}
