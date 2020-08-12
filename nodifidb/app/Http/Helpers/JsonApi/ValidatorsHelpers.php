<?php

namespace App\Http\Helpers\JsonApi;

use App\Models\Application\ValidationRule;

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

    static function getStrictRules($resourceType)
    {
        $rulesRecords = ValidationRule::strictRules($resourceType);

        $rules = [];
        foreach($rulesRecords as $rule) {
            if ($rule->value == 'validator') {
                // not supported yet
            }
            else {
                $field = $rule->field()->first();
                $rules[$field->name] = $rule->value;
            }
        }

        return $rules;
    }
}