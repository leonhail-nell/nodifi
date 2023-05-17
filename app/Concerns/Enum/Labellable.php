<?php

namespace App\Concerns\Enum;

trait Labellable
{
    public function label(): string
    {
        return $this->value;
    }
}
