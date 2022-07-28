<?php

namespace Tests\Concerns;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Eloquent\FactoryBuilder;
use Illuminate\Support\Collection;

class FactoryHelpers
{
    public static function makeResource($name, $data = [], $count = 1)
    {
        // 1 is the minimum we can create
        $count = max(1, $count);

        return $count == 1
            ? static::factory($name)->make($data)
            : static::factory($name)->times($count)->make($data);
    }

    // the reason for this function is to avoid errors with polymorphic relationships in the json api package
    public static function makePart($role, $resource = null, $attributes = [])
    {
        $part = self::makeResource('parts');

        foreach ($attributes as $field => $value) {
            $part->$field = $value;
        }

        if ($role == 'parent') {
            $parent = self::makeResource($resource);
            $part->parent()->associate($parent);
        }

        if ($role == 'child') {
            $child = self::makeResource($resource);
            $part->child()->associate($child);
        }

        $part->save();

        return $part;
    }

    public static function getRandomRecords($resource, $filter = [], $count = 1)
    {
        return Resources::getRandomRecords($resource, $filter, $count);
    }

    public static function factory($name): FactoryBuilder
    {
        return factory(Resources::getClass($name));
    }

    /**
     * Returns a collection of attributes that may be passed directly to a JSON API endpoint.
     */
    public static function apiFactory(string $resource, array $data = [], array $states = []): Collection
    {
        return collect(static::factory($resource)->states($states)->make($data))
            ->reject(fn ($value, $key) => str_contains($key, '_id') || in_array($key, Resources::getRelated($resource)))
            ->mapWithKeys(fn ($value, $key) => [str_replace('_', '-', $key) => $value]);
    }

    public static function normalise(Collection $attributes, bool $database = true): Collection
    {
        return $attributes
            ->when(
                $database,
                fn ($attributes) => $attributes->mapWithKeys(fn ($value, $key) => [str_replace('-', '_', $key) => $value]),
                fn ($attributes) => $attributes->mapWithKeys(fn ($value, $key) => [str_replace('_', '-', $key) => $value])
            );
    }
}
