<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\TriesFromNull;

enum YesNo: string
{
    use TriesFromNull;

    case Yes = 'Yes';

    case No = 'No';

    /**
     * Return an enum member for corresponding boolean value.
     *
     * Whilst we'll accept any `mixed` input, we only want to return a member
     * for a boolean resolution, and everything else should return as null.
     */
    public static function fromBooleanValue(mixed $boolean): ?static
    {
        // We won't accept empty(ish) strings, null, etc.
        if (blank($boolean)) {
            return null;
        }

        // We'll accept yes and no, but not other string values
        if (is_string($boolean) && ! in_array(strtolower($boolean), ['yes', 'no'])) {
            return null;
        }

        // We'll accept 0 and 1, but not other numeric values
        if (intval($boolean) == $boolean && ! in_array($boolean, [0, 1])) {
            return null;
        }

        return match (true) {
            filter_var($boolean, FILTER_VALIDATE_BOOLEAN) === true => self::Yes,
            filter_var($boolean, FILTER_VALIDATE_BOOLEAN) === false => self::No,
            default => null,
        };
    }

    public function toBoolean(): bool
    {
        return match ($this) {
            self::Yes => true,
            self::No => false,
        };
    }
}
