<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\CommonHelpers;
use App\Models\Application\ValidationRule;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;

class ValidatorsHelpers
{
    public static function getAllowedIncludePaths(string $resource)
    {
        $related = Resources::getRelated($resource);

        $allowedIncludePaths = [];

        foreach ($related as $resource => $alias) {
            $allowedIncludePaths[] = is_null($alias) ? $resource : $alias;
        }

        return $allowedIncludePaths;
    }

    public static function getAllowedFilteringParameters(string $resource, $blacklist = [])
    {
        $fields = self::getFieldsWithoutFk($resource, $blacklist);
        $relationships = array_keys(Resources::getRelatedAliases($resource));

        $allowedFiltering = array_merge($relationships, $fields);

        return $allowedFiltering;
    }

    public static function getAllowedSortParameters(string $resource, $blacklist = [])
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

    public static function getStrictRules($resourceType): array
    {
        return Cache::remember(
            "validation:strict:{$resourceType}",
            Date::now()->addMinutes(5),
            fn () => ValidationRule::strictRules($resourceType)
                ->whereIn('validator', ['Laravel', 'Rule'])
                ->get()
                ->groupBy->validation_field_name
                ->mapWithKeys(fn (Collection $rules, string $field) => [
                    $field => $rules->map(function (ValidationRule $validationRule) {
                        if ($validationRule->isLaravel()) {
                            return explode('|', $validationRule->data['rule']);
                        } elseif ($validationRule->isRule()) {
                            $config = data_get($validationRule->data, 'rule');
                            $ruleClass = array_shift($config);

                            return new $ruleClass(...$config);
                        }
                    })->filter()->values()->flatten()->toArray(),
                ])
                ->toArray()
        );
    }
}
