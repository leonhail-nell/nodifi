<?php

namespace App\Http\Helpers\JsonApi;

class ValidatorsHelpers
{
    static function getAllowedIncludePaths(String $resource)
    {
        $related = Resources::getRelated($resource);

        $allowedIncludePaths = [];
        foreach ($related as $resource => $alias) {
            $allowedIncludePaths[] = is_null($alias) ? $resource : $alias;
        }

        return $allowedIncludePaths;
    }

    static function getAllowedFilterParameters(String $resource, $blacklist = [])
    {
        return self::getAllowedParamWithoutFK($resource, $blacklist);
    }

    static function getAllowedSortParameters(String $resource, $blacklist = [])
    {
        return self::getAllowedParamWithoutFK($resource, $blacklist);
    }

    static function getAllowedParamWithoutFK($resource, $blacklist) {
        $fields = Resources::getTableColumns($resource, function($field) use ($blacklist) {
            $lastThreeChars = substr($field, -3);

            return $lastThreeChars !== '_id' && !in_array($field, $blacklist);
        });

        return $fields;
    }
}