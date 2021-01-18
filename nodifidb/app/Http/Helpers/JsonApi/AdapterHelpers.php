<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Document\Error;
use Illuminate\Support\Str;
use Neomerx\JsonApi\Exceptions\JsonApiException;

class AdapterHelpers
{
    const FILTERING_ENCLOSURE = ['[', ']'];
    const OPERATORS = ['<=', '>=', '>', '<', '!'];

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
        $fields = Resources::getTableColumns($resourceType);

        $query->where(function($query) use ($filters, $fields)
        {
            foreach($filters as $field => $data)
            {
                if (!in_array($field, $fields)) continue;

                $field = str_replace('-', '_', $field);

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
                        $logicalOperator = 'and';

                        foreach($conditions as $condition)
                        {
                            // if condition is a logical operator
                            if (Str::contains($condition, self::LOGICAL_OPERATORS)) {
                                $logicalOperator = $condition == ',' ? 'or' : 'and';
                            }
                            else
                            {
                                if (!Str::contains($condition, self::OPERATORS)) {
                                    $operator = '=';
                                    $value = $condition;
                                }
                                else
                                {
                                    foreach(self::OPERATORS as $_operator)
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
                                    $operator = $operator == '!' ? '!=' : $operator;
                                    $query->$where($field, $operator, $value);
                                }
                            }
                        }
                    }
                }
            }
        });

        // note: for debugging purposes, you can output the query string the filter generates with the code below:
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