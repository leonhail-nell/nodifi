<?php

declare(strict_types=1);

namespace App\Equifax\Concerns;

trait FormatsArray
{
    protected static function toInnerArrayItem(array $array): array
    {
        if ((array_keys($array)[0] ?? null) !== 0 && ! empty($array)) {
            $array = [$array];
        }

        return $array;
    }
}
