<?php

namespace App\Nodifi\Contracts;

interface AnnualisedFrequency
{
    public function annualMultiplier(): int;
}
