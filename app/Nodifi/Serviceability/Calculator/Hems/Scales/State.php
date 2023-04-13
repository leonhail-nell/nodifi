<?php

namespace App\Nodifi\Serviceability\Calculator\Hems\Scales;

use App\Nodifi\Enum\Values\State as StateValue;
use Illuminate\Support\Arr;

class State extends Lookup
{
    public function applicable(): bool
    {
        return $this->state->equals(StateValue::from(Arr::get($this->criteria, 'state')));
    }
}
