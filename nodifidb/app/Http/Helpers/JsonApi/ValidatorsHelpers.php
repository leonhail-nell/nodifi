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

    static function getAllowedFilteringParameters(String $resource)
    {
        return self::getAllowedParamWithoutFK($resource);
    }

    static function getAllowedSortingParameters(String $resource)
    {
        return self::getAllowedParamWithoutFK($resource);
    }

    static function getAllowedParamWithoutFK($resource) {
        $fields = Resources::getTableColumns($resource, function($field) {
            $lastThreeChars = substr($field, -3);
            return $lastThreeChars !== '_id';
        });

        return $fields;
    }

    static function getAllowedSortParameters(String $resource, $blacklist = [])
    {
        $fields = Resources::getTableColumns($resource, function($field) use ($blacklist) {
            $lastThreeChars = substr($field, -3);
            return $lastThreeChars !== '_id' && !in_array($field, $blacklist);
        });

        return $fields;
    }
}