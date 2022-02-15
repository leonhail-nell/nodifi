<?php

namespace App\Http\Helpers\Tests;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Eloquent\FactoryBuilder;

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
}
