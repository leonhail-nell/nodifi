<?php

declare(strict_types=1);

namespace App\Concerns\Enum;

use BackedEnum;
use Spatie\Enum\Enum;
use UnitEnum;

trait ResolvesEnum
{
    /**
     * Whilst the Spatie enum package will gladly accept an enum instance when passing to
     * its tryFrom method, PHP-native enums offer no such affordance, and will instead
     * throw an exception. We need to account for this in our enum resolution logic.
     *
     * @param  class-string<\BackedEnum|UnitEnum|\Spatie\Enum\Enum>  $type
     */
    public function toEnum(
        BackedEnum|UnitEnum|Enum|string|null $enum,
        string $type,
    ): BackedEnum|UnitEnum|Enum|null {
        return match (true) {
            is_string($enum) => $this->toEnumOfType($enum, $type),
            default => $enum
        };
    }

    /**
     * @param  class-string<\BackedEnum|UnitEnum|\Spatie\Enum\Enum>  $type
     */
    protected function toEnumOfType(string $value, string $type)
    {
        return match (true) {
            is_a($type, BackedEnum::class, allow_string: true), is_a($type, Enum::class) => $type::tryFrom($value),
            is_a($type, UnitEnum::class, allow_string: true) => constant("{$type}::{$value}"),
        };
    }
}
