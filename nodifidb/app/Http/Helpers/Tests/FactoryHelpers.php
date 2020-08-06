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
}