<?php

namespace App\Http\Helpers\Tests;

use App\Http\Helpers\JsonApi\Resources;

class FactoryHelpers
{
    public static function makeResource($name, $count = 1)
    {
        $data = null;

        if ($count < 1) {
            dd('Hey, why is the count ZERO or less? Why bother create a resource?');
        }

        if ($count == 1) {
            $data = factory(Resources::getClass($name))->make();
            $data->save();
        } else {
            $data = factory(Resources::getClass($name), $count)->make();

            foreach ($data as $resource) {
                $resource->save();
            }
        }

        return $data;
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
}
