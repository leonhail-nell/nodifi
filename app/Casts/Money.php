<?php

declare(strict_types=1);

namespace App\Casts;

use App\Nodifi\Money\Money as MoneyValue;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class Money implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?MoneyValue
    {
        return filled($value)
            ? MoneyValue::make($value)
            : null;
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if ($value instanceof MoneyValue) {
            return $value->toFloat();
        }

        return $value;
    }
}
