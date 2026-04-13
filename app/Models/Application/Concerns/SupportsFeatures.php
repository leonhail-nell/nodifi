<?php

namespace App\Models\Application\Concerns;

use BackedEnum;
use Illuminate\Contracts\Database\Eloquent\Builder;

trait SupportsFeatures
{
    /** @return literal-string */
    public function featureField(): string
    {
        return 'features';
    }

    public function supports(BackedEnum|int $feature): bool
    {
        $feature = $this->resolveFeatureValue($feature);

        return ($this->attributes[$this->featureField()] & $feature) === $feature;
    }

    /**
     * @param  array<int, BackedEnum>  $features
     */
    public function supportsAll(array $features): bool
    {
        return $this->supports($this->calculateFeatureMask($features));
    }

    /**
     * @param  array<int, BackedEnum>  $features
     */
    public function supportsAny(array $features): bool
    {
        return collect($features)
            ->filter(fn (BackedEnum $feature) => ($this->attributes[$this->featureField()] & $feature->value) === $feature->value)
            ->isNotEmpty();
    }

    public function scopeSupports(Builder $query, BackedEnum|int $feature): void
    {
        $feature = $this->resolveFeatureValue($feature);

        $query->whereRaw($this->featureField().' & ? = ?', [
            $feature,
            $feature,
        ]);
    }

    /**
     * @param  array<int, BackedEnum>  $features
     */
    public function scopeSupportsAll(Builder $query, array $features): void
    {
        $query->supports($this->calculateFeatureMask($features));
    }

    /**
     * @param  array<int, BackedEnum>  $features
     */
    public function scopeSupportsAny(Builder $query, array $features)
    {
        $query->where(function ($query) use ($features) {
            foreach ($features as $feature) {
                $query->orWhereRaw('('.$this->featureField().' & ? = ?)', [
                    $feature->value,
                    $feature->value,
                ]);
            }
        });
    }

    private function resolveFeatureValue(BackedEnum|int $feature)
    {
        return $feature instanceof BackedEnum ? $feature->value : $feature;
    }

    /**
     * @param  array<int, BackedEnum>  $features
     */
    private function calculateFeatureMask(array $features): int
    {
        return array_reduce($features, fn ($carry, $feature) => $carry | (int) $feature->value, 0);
    }
}
