<?php

namespace App\Http\Helpers\Tests;

use App\Http\Helpers\JsonApi\Resources;

class FactoryHelpers
{
    static function makeResource($name) {
        $resource = factory(Resources::getClass($name))->make();
        $resource->save();

        return $resource;
    }

    // the reason for this function is to avoid errors with polymorphic relationships in the json api package
    static function makePart($role, $resource = null) {
        $part = self::makeResource('parts');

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
}