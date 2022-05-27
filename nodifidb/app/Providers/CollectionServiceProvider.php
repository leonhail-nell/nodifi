<?php

namespace App\Providers;

use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;

class CollectionServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Collection::macro('bcsum', function ($callback = null, int $scale = 2) {
            /* @var \Illuminate\Support\Collection $this */
            if (is_null($callback)) {
                $callback = fn ($value) => $value;
            } else {
                $callback = $this->valueRetriever($callback);
            }

            return $this->reduce(function ($result, $item) use ($callback, $scale): float {
                return (float) bcadd($result, $callback($item), $scale);
            }, 0);
        });

        Collection::macro('whereKeyExists', function ($key) {
            /* @var \Illuminate\Support\Collection $this */
            return $this->filter(fn ($value) => isset($value->{$key}) && ! blank($value->{$key}));
        });
    }
}
