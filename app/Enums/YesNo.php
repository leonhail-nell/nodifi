<?php

declare(strict_types=1);

namespace App\Enums;

enum YesNo: string
{
    case Yes = 'Yes';

    case No = 'No';

    /**
     * Return an enum member for corresponding boolean value.
     *
     * Whilst we'll accept any `mixed` input, we only want to return a member
     * for a boolean resolution, and everything else should return as null.
     */
    public static function fromBoolean(mixed $boolean): ?static
    {
        return match (true) {
            $boolean === true => static::Yes,
            $boolean === false => static::No,
            default => null,
        };
    }
}
