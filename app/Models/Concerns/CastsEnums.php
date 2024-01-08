<?php

namespace App\Models\Concerns;

use Spatie\Enum\Enum;

trait CastsEnums
{
    /**
     * @template T
     *
     * @param  class-string<T>  $enumClass
     * @param  \Spatie\Enum\Enum|string|null  $value
     * @return T|null
     *
     * @throws \BadMethodCallException
     */
    protected function setEnum(string $enumClass, $value)
    {
        if (blank($value)) {
            return;
        }

        if (is_string($value)) {
            $value = call_user_func_array([$enumClass, 'from'], [$value]);
        }

        return $value ?? null;
    }

    /**
     * @template T
     *
     * @param  class-string<T>  $enumClass
     * @return T|null
     *
     * @throws \BadMethodCallException
     */
    protected function getEnum(string $enumClass, Enum|string|null $value)
    {
        if (is_null($value)) {
            return null;
        }

        return call_user_func_array([$enumClass, 'from'], [$value]);
    }
}
