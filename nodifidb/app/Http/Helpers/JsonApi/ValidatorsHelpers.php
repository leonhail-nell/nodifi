<?php

namespace App\Http\Helpers\JsonApi;

class ValidatorsHelpers
{
    static function getAllowedIncludePaths($resource)
    {
        $related = Resources::getRelated($resource);

        $allowedIncludePaths = [];
        foreach ($related as $resource => $alias) {
            $allowedIncludePaths[] = is_null($alias) ? $resource : $alias;
        }

        return $allowedIncludePaths;
    }
}