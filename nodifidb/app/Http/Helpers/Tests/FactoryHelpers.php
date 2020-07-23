<?php

namespace App\Http\Helpers\Tests;

class FactoryHelpers
{
    static function makeResource($name) {
        $resource = factory(config("models.tenants.$name"))->make();
        $resource->save();

        return $resource;
    }
}