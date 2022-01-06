<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\ValidationRule;

class ValidatorsHelpers
{
    public static function getAllowedIncludePaths(String $resource)
    {
        $related = Resources::getRelated($resource);

        $allowedIncludePaths = [];
        foreach ($related as $resource => $alias) {
            $allowedIncludePaths[] = is_null($alias) ? $resource : $alias;
        }

        return $allowedIncludePaths;
    }

    public static function getAllowedFilteringParameters(String $resource, $blacklist = [])
    {
        $fields = self::getFieldsWithoutFk($resource, $blacklist);
        $relationships = array_keys(Resources::getRelatedAliases($resource));

        $allowedFiltering = array_merge($relationships, $fields);

        return $allowedFiltering;
    }

    public static function getAllowedSortParameters(String $resource, $blacklist = [])
    {
        return self::getFieldsWithoutFk($resource, $blacklist);
    }

    public static function getFieldsWithoutFk($resource, $blacklist = [])
    {
        $foreignKeys = Resources::getFkFields($resource);
        $fields = Resources::getTableColumns($resource, function ($field) use ($foreignKeys, $blacklist) {
            return ! in_array($field, $foreignKeys) && ! in_array($field, $blacklist);
        });

        return CommonHelpers::dasherizeArr($fields, 'values');
    }

    public static function getStrictRules($resourceType)
    {
        $rulesRecords = ValidationRule::strictRules($resourceType)->get();

        $rules = [];
        foreach ($rulesRecords as $rule) {
            // if ($rule->validator != "Laravel") {
            //     throw new \Exception('Error: Database misconfiguration. Validation rules that do not use the Laravel validator can not be strict (feature not supported yet).');
            // } else {
            //     $field = $rule->field()->first();
            //     $fieldName = str_replace('_', '-', $field->name);
            // 	$rules[$fieldName][] = $rule->data['rule'];
            // }
            if ($rule->validator == 'Laravel') {
                $field = $rule->field()->first();
                $fieldName = str_replace('_', '-', $field->name);
                $rules[$fieldName][] = $rule->data['rule'];
            }
        }

        foreach ($rules as $field => $rulesArr) {
            $rules[$field] = implode('|', $rulesArr);
        }

        return $rules;
    }
}
