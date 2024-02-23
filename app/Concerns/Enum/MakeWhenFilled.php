<?php

declare(strict_types=1);

namespace App\Concerns\Enum;

use TypeError;
use ValueError;

trait MakeWhenFilled
{
    /**
     * Attempts to create and return the enum if the passed `$enum` is filled. This
     * allows the `$enum` to be either empty, or a valid enum value. If the `$enum`
     * is an invalid value for the supplied type, an Exception will be thrown.
     *
     * @throws ValueError
     * @throws TypeError
     */
    public static function whenFilled(string|int|null $value): static|null
    {
        return filled($value) ? static::from($value) : null;
    }
}
