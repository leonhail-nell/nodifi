<?php

namespace App\Nodifi\Enum\Concerns;

use App\Nodifi\Enum\Enum;
use BackedEnum;
use Illuminate\Support\Arr;
use Spatie\Enum\Enum as BaseEnum;
use UnitEnum;

trait MapsToLender
{
    public static function fromNodifi(UnitEnum|BaseEnum|string|null $enum = null): UnitEnum|BaseEnum|null
    {
        $current = static::resolveValue($enum);

        if (static::class instanceof UnitEnum) {
            $class = $enum::class;

            return constant("{$class}::{$current}");
        }

        // @phpstan-ignore-next-line
        return static::tryFrom(static::resolveValue(
            $current ? Arr::get(static::map(), $current, static::lenderDefault()) : static::lenderDefault()
        ));
    }

    public static function lenderDefault(): UnitEnum|BaseEnum|null
    {
        return null;
    }

    protected static function resolveValue(UnitEnum|BaseEnum|string|null $value): ?string
    {
        return match (true) {
            $value instanceof BackedEnum => $value->value,
            $value instanceof UnitEnum => $value->name,
            $value instanceof BaseEnum => (string) $value,
            default => $value ?: ''
        };
    }

    public function toNodifi(): UnitEnum|Enum|null
    {
        $match = with(array_flip(static::map()), fn ($map) => Arr::get($map, match (true) {
            $this instanceof BackedEnum => $this->value,
            $this instanceof UnitEnum => $this->name,
            default => (string) $this
        }));

        if (in_array(UnitEnum::class, class_implements($enum = $this->nodifiEnum()))) {
            return constant("{$enum}::{$match}");
        }

        return call_user_func([$this->nodifiEnum(), 'tryFrom'], $match);
    }
}
