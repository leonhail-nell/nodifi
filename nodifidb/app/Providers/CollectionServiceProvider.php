<?php

namespace App\Providers;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use LengthException;

class CollectionServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Collection::macro('bcsum', function ($callback = null, int $scale = 2) {
            /** @var \Illuminate\Support\Collection $this */
            if (is_null($callback)) {
                $callback = fn ($value) => $value;
            } else {
                $callback = $this->valueRetriever($callback);
            }

            return $this->reduce(function ($result, $item) use ($callback, $scale): float {
                return (float) bcadd((string) $result, (string) $callback($item), $scale);
            }, 0);
        });

        Collection::macro('whereKeyExists', function ($key) {
            /** @var \Illuminate\Support\Collection $this */
            return $this->reject(fn ($value) => blank(data_get($value, $key)));
        });

        /*
         * The goal of transpose is to rotate a multidimensional array,
         * turning the rows into columns and the columns into rows.
         *
         * @link https://github.com/spatie/laravel-collection-macros#transpose
         */
        Collection::macro('transpose', function () {
            if ($this->isEmpty()) {
                return new static;
            }

            $firstItem = $this->first();

            $expectedLength = is_countable($firstItem) ? count($firstItem) : 0;

            array_walk($this->items, function ($row) use ($expectedLength) {
                if (is_countable($row) && count($row) !== $expectedLength) {
                    throw new LengthException("Element's length must be equal.");
                }
            });

            $items = array_map(function (...$items) {
                return new static($items);
            }, ...array_map(function ($items) {
                return $this->getArrayableItems($items);
            }, array_values($this->items)));

            return new static($items);
        });

        Collection::macro('kebabKeys', function () {
            return $this->mapWithKeys(fn ($value, $key) => [Str::kebab(Str::camel($key)) => $value]);
        });

        Collection::macro('asResource', function (string $resource): Collection {
            return $this
                ->reject(function ($value, $key) use ($resource) {
                    return Str::endsWith($key, '_id') || in_array($key, Resources::getRelated($resource));
                })
                ->mapWithKeys(fn ($value, $key) => [str_replace('_', '-', $key) => $value]);
        });

        /*
         * Convert a flattened "dot" notation array to an expanded array.
         *
         * This was added in Laravel 8.74, and can later be removed.
         *
         * @link https://github.com/laravel/framework/commit/78637dcc784e8c85e08490d47098cd7531dcaa81
         */
        Arr::macro('undot', function ($array) {
            $results = [];

            foreach ($array as $key => $value) {
                static::set($results, $key, $value);
            }

            return $results;
        });
    }
}
