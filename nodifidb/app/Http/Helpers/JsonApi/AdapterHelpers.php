<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class AdapterHelpers
{
    const FILTERING_ENCLOSURE = ['[', ']'];
    const CONDITIONAL_OPERATORS = ['<=', '>=', '>', '<', '!', '%'];
    const OPERATOR_ALIASES = [
        '!' => '!=',
        '%' => 'like'
    ];

    /**
     * note:
     * * WHERE
     * * - comma (,) is "OR"
     * * - semi-colon (;) is "AND"
     *
     * * source: https://helpcenter.veeam.com/docs/backup/rest/query_and_or.html?ver=100
     */
    const LOGICAL_OPERATORS = [',', ';'];
    const LOGICAL_OPERATORS_REGEX = '/(,|;)/';

    private static $fields;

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
    static function filterFields($resourceType, $query, $filters)
    {
        self::$fields = Resources::getTableColumns($resourceType);

        $query->where(function($query) use ($filters)
        {
            foreach($filters as $field => $data)
            {
                self::filterField($field, $data, $query);
            }
        });

        // note: for debugging purposes, you can output the query string the filter generates with the code below:
        debug('filter', Str::replaceArray('?', $query->getBindings(), $query->toSql()));
    }

    static function filterRelationships($resourceType, $query, $filters)
    {
        $related = Resources::getRelatedAliases($resourceType);
        $resource = Resources::getClass($resourceType);
        $fields = Resources::getSchemaFields($resourceType);

        foreach ($filters as $relationship => $data)
        {
            if (!array_key_exists($relationship, $related)) continue;

            $relationship = $related[$relationship];

            /**
             * note:
             * * $data can return as either:
             *
             * * 1) a string (from filter[relationship]=value) OR
             * * 2) an array (from filter[relationship][field]=value)
             *
             * * if an array, $data's content is [field => value].
             */

            if (is_array($data))
            {
                $field = array_keys($data);

                $field = array_pop($field);
                $values = array_pop($data);

                $filteredIds = $resource::whereHas($relationship, function($query) use ($field, $values)
                {
                    $table = $query->getModel()->getTable();

                    self::$fields = Schema::getColumnListing($table);

                    self::filterField($field, $values, $query);

                })->pluck('id')->toArray();
            }
            else
            {
                // filter[relationship]=null - only resources with no relationship
                // filter[relationship]=!null - only resources with relationship
                // filter[relationship]=id,null - onluy resources with either the id or null

                $filteredIds = [];

                $relationshipIds = array_filter(explode(',', $data));

                if (in_array('[!null]', $relationshipIds))
                {
                    $filteredIds = $resource::has($relationship)->pluck('id')->toArray();
                }
                else
                {
                    $hasNull = in_array('null', $relationshipIds);
                    $relationshipIds = array_filter($relationshipIds, function($id) { return $id != 'null'; });

                    // $guids = $resource::with($relationship)->getRelation('application')->whereIn('id', $relationshipIds)->pluck('guid')->toArray();

                    $filteredIds = $resource::whereHas($relationship, function($query) use ($relationshipIds)
                    {
                        $query->whereIn('id', $relationshipIds);

                    })->pluck('id')->toArray();

                    if ($hasNull)
                    {
                        $filteredIds = array_merge($filteredIds, $resource::whereDoesntHave($relationship)->pluck('id')->toArray());
                    }
                }

            }

            // * if no record is found with the value, we filter out a non existent ID
            $filteredIds = $filteredIds ?: [-1];

            $query->where(function($query) use ($filteredIds) {
                $query->whereIn('id', $filteredIds);
            });
        }

        // note: for debugging purposes, you can output the query string the filter generates with the code below:
        debug('filterRelationships', Str::replaceArray('?', $query->getBindings(), $query->toSql()));
    }

    static function filterField($field, $data, $query)
    {
        $field = str_replace('-', '_', $field);

        if (!in_array($field, self::$fields)) return;

        // group each field filters in their own queries
        $query->where(function($query) use ($field, $data)
        {
            if (!Str::containsAll($data, self::FILTERING_ENCLOSURE))
            {
                $data != 'null' ? $query->where($field, $data) : $query->whereNull($field);
            }
            else
            {
                // [>=3000;<4050]
                while(Str::containsAll($data, self::FILTERING_ENCLOSURE))
                {
                    $data = Str::beforeLast(Str::after($data, '['), ']');
                    // e.g, >=3000;<4050

                    $conditions = preg_split(self::LOGICAL_OPERATORS_REGEX, $data, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
                    /**
                     * [ >=3000, ;, <4050 ]
                     */
                    $logicalOperator = 'and';

                    $orWhereNull = false;

                    foreach($conditions as $condition)
                    {
                        // if condition is a logical operator
                        if (in_array($condition, self::LOGICAL_OPERATORS)) {
                            $logicalOperator = $condition == ',' ? 'or' : 'and';
                        }
                        else
                        {
                            if (!Str::contains($condition, self::CONDITIONAL_OPERATORS)) {
                                $operator = '=';
                                $value = $condition;
                            }
                            else
                            {
                                foreach(self::CONDITIONAL_OPERATORS as $_operator)
                                {
                                    if (str_contains($condition, $_operator))
                                    {
                                        $value = Str::after($condition, $_operator);
                                        $operator = $_operator;
                                        break;
                                    }
                                }
                            }

                            $where = $logicalOperator == 'and' ? 'where' : 'orWhere';

                            if ($value == 'null') {
                                $where .= ($operator == '!' ? 'notNull' : 'Null');
                                $query->$where($field);
                            }
                            else {
                                $orWhereNull = $operator == '!';
                                $operator = self::OPERATOR_ALIASES[$operator] ?? $operator;

                                self::formatValue($value, $operator);

                                $query->$where($field, $operator, $value);

                            }
                        }
                    }

                    $query->when($orWhereNull, function($query) use ($field) {
                        $query->orWhereNull($field);
                    });
                }
            }
        });
    }

    static function formatValue(&$value, $operator)
    {
        switch ($operator)
        {
            case 'like':
                $value = "%$value%";
            break;

            default: break;
        }
    }
}