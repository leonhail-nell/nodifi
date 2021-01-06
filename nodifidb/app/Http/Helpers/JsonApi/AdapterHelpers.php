<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\JsonApi\Resources;

class AdapterHelpers
{
    static function getIncludePaths($resource)
    {
        $relatedAliases = Resources::getRelatedAliases($resource);

        return $relatedAliases;
    }

    static function filterFields($resource, $query, $filters)
    {
        // specific whitelisted fields
        $fields = config("jsonapi-v1-adapters.$resource.filter-fields");

        // allow all fields
        if (is_null($fields) || empty($fields)) {
            $fields = Resources::getTableColumns($resource);
        }

        foreach ($fields as $field)
        {
            $filterField = str_replace('_', '-', $field);
            $filter = $filters->get($filterField);

            if (isset($filter))
            {
                $values = array_unique(explode(',', $filter));

                if (count($values) > 1) {
                    $query->whereIn($field, $values);
                }
                else
                {
                    // NOTE: not yet able to support multiple operator
                    // e.g. field1 >= val1 and field1 < val2
                    $operators = ['>', '>=', '<', '<='];
                    $operator = array_filter($operators, function($op) use ($values) {
                        return strpos($values[0], $op) !== false;
                    });

                    if (empty($operator)) {
                        $query->where($field, $values);
                    } else {
                        $operator = array_pop($operator);
                        $values = str_replace($operator, "", array_pop($values));
                        $query->where($field, $operator, $values);
                    }
                }
            }
        }

        // dd($query->toSql());
    }

    static function filterRelationships($resourceType, $query, $filters)
    {
        $related = Resources::getRelatedAliases($resourceType);
        $resource = Resources::getClass($resourceType);

        foreach ($filters as $relationship => $id)
        {
            if (!array_key_exists($relationship, $related)) continue;

            $id = str_contains($id, ',') ? explode(',', $id) : [$id];
            $relationship = $related[$relationship];

            $filteredIds = $resource::whereHas($relationship, function($query) use ($id) {
                $query->whereIn('id', $id);
            })->pluck('id')->toArray();

            $query->whereIn('id', $filteredIds);
        }
    }
}