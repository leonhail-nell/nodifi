<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use Illuminate\Support\Facades\Schema;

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
            $resource = config("models.tenants.$resource");
            $fields = Schema::getColumnListing((new $resource)->getTable());
        }

        foreach ($fields as $field)
        {
            $filter = $filters->get($field);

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
}