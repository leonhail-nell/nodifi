<?php

namespace App\Nodifi\Serviceability\Calculator\Concerns;

use App\Nodifi\Money\Money;

trait HasDependants
{
    public function dependantAddition(): Money
    {
        return Money::make(0);
    }

    public function applicableDependantAddition(): Money
    {
        return $this->dependantAddition()->multipliedBy(
            $this->input->dependantCount
        );
    }
}
