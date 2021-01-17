<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Document\Error;
use Illuminate\Support\Str;
use Neomerx\JsonApi\Exceptions\JsonApiException;

class AdapterHelpers
{
    const ALLOWED_OPERATORS = ['>', '<', '<=', '>=', '!=', '='];

    static function getIncludePaths($resource)
    {
        $relatedAliases = Resources::getRelatedAliases($resource);

        return $relatedAliases;
    }

    /**
     * note:
     * * 1. Package's filter function only gets the last field filtered in the query param.
     *
     * * e.g. ?filter[field1]=value1&filter[field1]=value2
     * * only [field1]=value2 will be used
     */
    static function filterFields($resource, $query, $filters)
    {
        $resource = Resources::getClass($resource);

        $query->where(function($query) use ($filters)
        {
            foreach($filters as $field => $data)
            {
                $field = str_replace('-', '_', $field);

                /**
                 * note:
                 * * Allows for multiple OPTIONAL values
                 * * [field]=value1,orValue2
                 *
                 * * e.g.
                 * * [email]=his@email.com,her@email.com
                 * * returns where email is either of the two
                 *
                 * * array_filter removes empty values
                 */
                $values = array_filter(explode(',', $data));

                foreach($values as $value)
                {
                    /**
                     * note:
                     * * Gets operator if exists using this format:
                     * * [field]=value|operator|logicalOperator(if_multiple, defaults to "or")
                     *
                     * * e.g. (no spaces)
                     * * [username] = jpaoloag | !
                     * * [amount] = 1000 | >
                     */
                    // dd(str_getcsv($value, '|', "'"));
                    // https://www.php.net/manual/en/function.array-pad.php
                    list($value, $operator, $logicalOperator) = array_pad(explode('|', $value), 3, null);

                    $value = is_numeric($value) ? floatval($value) : $value;

                    if ($operator && !in_array($operator, self::ALLOWED_OPERATORS))
                    {
                        $error = Error::create([
                            'title' => 'Invalid Operator',
                            'detail' => 'Only the following operators are allowed: >, <, <=, >=, !=, =',
                            'status' => '400',
                        ]);

                        throw new JsonApiException($error, 422);
                    }

                    // * Default operator is EQUALS
                    $operator = $operator ?? '=';

                    /**
                     * note:
                     * * if logicalOperator is provided, use that
                     * * else if operator is EQUALS, use 'or' else use 'and'
                     */
                    $logicalOperator = $logicalOperator ?? ($operator == '=' ? 'or' : 'and');
                    $where = $logicalOperator == 'or' ? 'orWhere' : 'where';

                    if ($value == 'null')
                    {
                        switch ($operator)
                        {
                            case '=':
                                $query->{$where.'Null'}($field);
                                break;
                            case '!=':
                                $query->{$where.'NotNull'}($field);
                                break;
                            default: break;
                        }
                    }
                    else {
                        $query->$where($field, $operator, $value);
                    }
                }
            }
        });

        // dd(Str::replaceArray('?', $query->getBindings(), $query->toSql()));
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