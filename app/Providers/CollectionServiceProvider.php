<?php

namespace App\Providers;

use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use LengthException;

class CollectionServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Collection::macro('bcsum', function ($callback = null, int $scale = 2) {
            /** @var Collection $this */
            if (is_null($callback)) {
                $callback = fn ($value) => $value;
            } elseif (! is_string($callback) && is_callable($callback)) {
                // already callable — use as-is
            } else {
                $key = $callback;
                $callback = fn ($item) => data_get($item, $key);
            }

            return $this->reduce(function ($result, $item) use ($callback, $scale): float {
                return (float) bcadd((string) $result, (string) $callback($item), $scale);
            }, 0);
        });

        Collection::macro('whereKeyExists', function ($key) {
            /** @var Collection $this */
            return $this->reject(fn ($value) => blank(data_get($value, $key)));
        });

        /*
         * The goal of transpose is to rotate a multidimensional array,
         * turning the rows into columns and the columns into rows.
         *
         * @link https://github.com/spatie/laravel-collection-macros#transpose
         */
        Collection::macro('transpose', function () {
            /** @var Collection $this */
            if ($this->isEmpty()) {
                return new Collection();
            }

            $firstItem = $this->first();

            $expectedLength = is_countable($firstItem) ? count($firstItem) : 0;

            $this->each(function ($row) use ($expectedLength) {
                if (is_countable($row) && count($row) !== $expectedLength) {
                    throw new LengthException("Element's length must be equal.");
                }
            });

            $rows = $this->values()->map(fn ($item) => array_values(collect($item)->all()))->all();
            $items = array_map(fn (mixed ...$cols) => new Collection(array_values($cols)), ...$rows);

            return new Collection($items);
        });

        Collection::macro('kebabKeys', function () {
            /** @var Collection $this */
            return $this->mapWithKeys(fn ($value, $key) => [Str::kebab(Str::camel($key)) => $value]);
        });

        Collection::macro('mergeWhen', function ($value, $items): Collection {
            /** @var Collection $this */
            return $this->when($value, fn (Collection $collection) => $collection->merge($items));
        });

        Collection::macro('mergeUnless', function ($value, $items): Collection {
            /** @var Collection $this */
            return $this->unless($value, fn (Collection $collection) => $collection->merge($items));
        });

        Collection::macro('pushWhen', function ($value, $items): Collection {
            /** @var Collection $this */
            return $this->when($value, fn (Collection $collection) => $collection->push($items));
        });
    }
}
