<?php

namespace App\Nodifi\Concerns;

trait Makeable
{
    /**
     * Make a new instance of the using class.
     */
    public static function make(...$arguments): static
    {
        /** @phpstan-ignore new.static */
        return new static(...$arguments);
    }
}
