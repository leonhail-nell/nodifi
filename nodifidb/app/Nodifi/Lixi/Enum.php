<?php

namespace App\Nodifi\Lixi;

use Spatie\Enum\Enum as BaseEnum;

class Enum extends BaseEnum
{
    public function toNodifi(): ?string
    {
        return $this->value;
    }
}
