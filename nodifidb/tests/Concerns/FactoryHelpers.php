<?php

namespace Tests\Concerns;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Eloquent\FactoryBuilder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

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

    public static function factory($name, ?int $count = null): FactoryBuilder
    {
        return factory(Resources::getClass($name), $count);
    }

    /**
     * Returns a collection of attributes that may be passed directly to a JSON API endpoint.
     */
    public static function apiFactory(string $resource, array $data = [], array $states = []): Collection
    {
        $class = sprintf('App\\Models\\Application\\%s', Str::studly(Str::singular($resource)));

        return collect(factory($class)->states($states)->make($data)->toArray())->asResource($resource);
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
