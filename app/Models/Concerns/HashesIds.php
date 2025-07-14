<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Arr;
use Vinkla\Hashids\Facades\Hashids;

/**
 * @property-read string $hashed_id
 */
trait HashesIds
{
    public function scopeWhereHashedId(Builder $query, string $hashId)
    {
        $query->where([$this->getKeyName() => Arr::first(Hashids::connection('padded')->decode($hashId))]);
    }

    protected function hashedId(): Attribute
    {
        return Attribute::get(fn () => Hashids::connection('padded')->encode($this->getKey()));
    }
}
