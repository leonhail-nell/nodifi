<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\JsonApi\Resources;

class AdapterHelpers
{
    static function getIncludePaths($resource) {
        $related = Resources::getRelated($resource);

        $includePaths = [];
        foreach($related as $resource => $alias) {
            $path = is_null($alias) ? $resource : $alias;

            $includePaths[$path] = $resource;
        }

        return $includePaths;
    }
}