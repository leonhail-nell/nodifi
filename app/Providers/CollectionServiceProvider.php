<?php

namespace App\Providers;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use LengthException;

class CollectionServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Collection::macro('bcsum', function ($callback = null, int $scale = 2) {
            /** @var \Illuminate\Support\Collection $this */
            if (is_null($callback)) {
                $callback = fn ($value) => $value;
            } else {
                // @phpstan-ignore-next-line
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
            /** @var \Illuminate\Support\Collection $this */
            if ($this->isEmpty()) {
                return new Collection();
            }

            $firstItem = $this->first();

            $expectedLength = is_countable($firstItem) ? count($firstItem) : 0;

            // @phpstan-ignore-next-line
            array_walk($this->items, function ($row) use ($expectedLength) {
                if (is_countable($row) && count($row) !== $expectedLength) {
                    throw new LengthException("Element's length must be equal.");
                }
            });

            $items = array_map(function (...$items) {
                return new Collection($items);
            }, ...array_map(function ($items) {
                // @phpstan-ignore-next-line
                return $this->getArrayableItems($items);
            }, array_values($this->items))); // @phpstan-ignore-line

            return new Collection($items);
        });

        Collection::macro('kebabKeys', function () {
            /** @var \Illuminate\Support\Collection $this */
            return $this->mapWithKeys(fn ($value, $key) => [Str::kebab(Str::camel($key)) => $value]);
        });

        Collection::macro('asResource', function (string $resource): Collection {
            /** @var \Illuminate\Support\Collection $this */
            return $this
                ->reject(function ($value, $key) use ($resource) {
                    return Str::endsWith($key, '_id')
                        || in_array($key, Resources::getRelated($resource))
                        // @phpstan-ignore-next-line
                        || in_array($key, (Resources::getModel($resource))::$excludeFromSchemaAttributes ?? []);
                })
                ->mapWithKeys(fn ($value, $key) => [str_replace('_', '-', $key) => $value]);
        });

        Collection::macro('mergeWhen', function ($value, $items): Collection {
            /** @var \Illuminate\Support\Collection $this */
            return $this->when($value, fn (Collection $collection) => $collection->merge($items));
        });

        Collection::macro('mergeUnless', function ($value, $items): Collection {
            /** @var \Illuminate\Support\Collection $this */
            return $this->unless($value, fn (Collection $collection) => $collection->merge($items));
        });

        Collection::macro('pushWhen', function ($value, $items): Collection {
            /** @var \Illuminate\Support\Collection $this */
            return $this->when($value, fn (Collection $collection) => $collection->push($items));
        });
    }
}
