<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\Tests\CommonHelpers;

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

    static function getAllowedFilteringParameters(String $resource, $blacklist = [])
    {
        return self::getAllowedParamWithoutFK($resource, $blacklist);
    }

    static function getAllowedSortParameters(String $resource, $blacklist = [])
    {
        return self::getAllowedParamWithoutFK($resource, $blacklist);
    }

    static function getAllowedParamWithoutFK($resource, $blacklist = [])
    {
        $foreignKeys = Resources::getFkFields($resource);
        $fields = Resources::getTableColumns($resource, function ($field) use ($foreignKeys, $blacklist) {
            return !in_array($field, $foreignKeys) && !in_array($field, $blacklist);
        });

        return CommonHelpers::dasherizeArr($fields, 'values');
    }
}
