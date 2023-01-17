<?php

namespace App\Nodifi\Enum\Concerns;

use App\Nodifi\Enum\Enum;
use Illuminate\Support\Arr;
use Spatie\Enum\Enum as BaseEnum;

trait MapsToLender
{
    /**
     * @param  \App\Nodifi\Enum\Enum|string|null  $enum
     */
    public static function fromNodifi($enum = null): ?BaseEnum
    {
        return static::tryFrom(
            Arr::get(static::map(), (string) $enum, static::lenderDefault())
        );
    }

    public static function lenderDefault(): ?BaseEnum
    {
        return null;
    }

    public function toNodifi(): ?Enum
    {
        $match = with(array_flip(static::map()), fn ($map) => Arr::get($map, (string) $this));

        return call_user_func([$this->nodifiEnum(), 'tryFrom'], $match);
    }
}
