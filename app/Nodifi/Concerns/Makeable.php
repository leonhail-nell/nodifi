<?php

namespace App\Nodifi\Concerns;

trait Makeable
{
    /**
     * Make a new instance of the using class.
     */
    public static function make(mixed ...$arguments): static
    {
        $class = static::class;

        return new $class(...$arguments);
    }
}
