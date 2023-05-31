<?php

namespace App\Models\Application\Concerns;

use BackedEnum;
use Illuminate\Contracts\Database\Eloquent\Builder;

trait SupportsFeatures
{
    public function featureField(): string
    {
        return 'features';
    }

    public function supports(BackedEnum|int $feature): bool
    {
        $feature = $feature instanceof BackedEnum ? $feature->value : $feature;

        return ($this->{$this->featureField()} & $feature) === $feature;
    }

    public function scopeSupports(Builder $query, BackedEnum|int $feature): void
    {
        $feature = $feature instanceof BackedEnum ? $feature->value : $feature;

        $query->whereRaw("{$this->featureField()} & ? = ?", [
            $feature,
            $feature,
        ]);
    }
}
