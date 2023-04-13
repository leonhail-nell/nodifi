<?php

namespace App\Nodifi\Concerns;

trait Makeable
{
    /**
     * Make a new instance of the using class.
     *
     * @return static
     */
    public static function make(...$arguments)
    {
        return new static(...$arguments);
    }
}
