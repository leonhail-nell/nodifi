<?php

namespace App\Http\Helpers\JsonApi;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class Filter {

    private $resourceType, $resourceClass, $resourceFields, $mainQuery, $filters;

    private $complexWhere;

    public function __construct($resourceType, $query, $filters) {

        $this->resourceType          = $resourceType;
        $this->resourceClass         = Resources::getClass($resourceType);
        $this->resourceFields        = Resources::getTableColumns($resourceType);
        $this->resourceRelationships = Resources::getRelatedAliases($resourceType);

        $this->mainQuery   = $query;
        $this->filters     = $filters;

        $this->complexWhere = 'where';
    }

    public function run() {

        foreach($this->filters as $key => $value)
        {
            if ( is_numeric($key) )
            {
                if (substr($value, 0, 1) != '[' || substr($value, -1, 1) != ']' ) {
                    abort(400, "Malformed Complex Filter. Must be enclosed with brackets -> [your-filter(s)]");
                }

                $strFilter = Str::after(Str::beforeLast($value, ']'), '[');

                $this->filterComplex($strFilter, true);
            }
            else {
                // todo: do simple. apply old logic of simple filtering in AdapterHelpers
                continue;
                // if $key is field, filterByField
                // else $key is relationship, filterByRelationship
            }

            unset($this->filters[$key]);
        }

        debug('filter', Str::replaceArray('?', $this->mainQuery->getBindings(), $this->mainQuery->toSql()));

        return $this->mainQuery;
    }

    private function filterComplex($strFilter) {

        $filterData = $this->parseFilters($strFilter);

        $this->mainQuery->where(function($subQuery) use ($filterData) {

            $subQueryWhere = 'where';

            $fnFilter = function($query, $data, &$where) {

                if ($operator = $this->getLogicalOperator($data)) {
                    $where = $this->formatWhereStr($operator);
                }
                else {

                    list($compareFrom, $operator, $compareTo, $comparisonType) = $this->parseCondition($data);

                    if ($comparisonType == 'field') {
                        $filter = $this->filterField($compareFrom, $operator, $compareTo);
                    }
                    else if ($comparisonType == 'relationship') {
                        $filter = $this->filterRelationship($compareFrom, $operator, $compareTo, $where);
                    }

                    $query->$where($filter);
                }
            };

            // see sample $filterData in parseFilters
            foreach($filterData as $data) {

                if (is_array($data)) {
                    $subQuery->$subQueryWhere(function($query) use ($data, $fnFilter, &$subQueryWhere) {

                        foreach($data as $filter) {
                            $fnFilter($query, $filter, $subQueryWhere);
                        }
                    });
                }
                else {
                    $fnFilter($subQuery, $data, $subQueryWhere);
                }
            }
        });
    }

    private function filterField($field, $operator, $value) {

        $field = $this->formatField($field);

        $filter = ($value == 'null') ?
                    $this->nullFieldFilter($operator, $field) :
                    $this->fieldFilter($field, $operator, $value);

        return $filter;
    }

    private function nullFieldFilter($operator, $field) {

        if ($operator == '=') {
            $nullWhere = "whereNull";
        }
        else if ($operator == '!=') {
            $nullWhere = "whereNotNull";
        }

        return function($query) use ($nullWhere, $field) {
            $query->$nullWhere($field);
        };
    }

    private function fieldFilter($field, $operator, $value) {

        return function($query) use ($field, $operator, $value) {

            if ($operator == '~') {
                $operator = 'like';
                $value    = "%$value%";
            }
            else if ($operator == '!~') {
                $operator = 'not like';
                $value    =  "%$value%";
            }

            $query->where($field, $operator, $value);

            if (str_contains($operator, '!')) {
                $query->orWhereNull($field);
            }
        };
    }

    private function filterRelationship($relationship, $operator, $value) {

        list($alias, $field) = array_pad( explode('.', $relationship), 2, null );

        if ($field) {

            $field = $this->formatField($field);
            $relationship = $this->resourceRelationships[$alias];

            $resourceInstance = new $this->resourceClass;
            $relatedResourceTable = $resourceInstance->{$relationship}()->getRelated()->getTable();

            if ( !in_array($field, Schema::getColumnListing($relatedResourceTable)) ) {
                abort(400, "Related resource's [$alias] field [$field] does not exist. Filter: $alias.$field");
            }
        }

        $filter = ($value == 'null') ?
                    $this->nullRelationshipFilter($operator, $relationship, $field) :
                    $this->relationshipFilter($relationship, $value, $operator, $field);

        return $filter;
    }

    private function nullRelationshipFilter($operator, $relationship, $field) {

        if ($field) return $this->nullRelationshipFieldFilter($operator, $relationship, $field);

        if ($operator == '=') {
            $nullWhere = "doesntHave";
        }
        else if ($operator == '!=') {
            $nullWhere = "has";
        }

        $ids = $this->resourceClass::$nullWhere($relationship)->pluck('id')->toArray();

        return function($query) use ($ids) {
            $query->whereIn('id', $ids);
        };
    }

    private function nullRelationshipFieldFilter($operator, $relationship, $field) {

        return function($query) use ($operator, $field, $relationship) {

            $ids = $this->resourceClass::whereHas($relationship,
                $this->nullFieldFilter($operator, $field)
            )->pluck('id')->toArray();

            $query->whereIn('id', $ids);
        };
    }

    private function relationshipFilter($relationship, $value, $operator, $field) {

        if ($field) return $this->relationshipFieldFilter($relationship, $value, $operator, $field);

        return function($query) use ($relationship, $value) {

            $relationshipIds = explode(',', $value);

            $ids = $this->resourceClass::whereHas($relationship, function($query) use ($relationshipIds) {
                $query->whereIn('id', $relationshipIds);
            })->pluck('id')->toArray();

            $query->whereIn('id', $ids);
        };
    }

    private function relationshipFieldFilter($relationship, $value, $operator, $field) {

        return function($query) use ($relationship, $field, $operator, $value) {

            $ids = $this->resourceClass::whereHas(
                $relationship, $this->fieldFilter($field, $operator, $value)
            )->pluck('id')->toArray();

            $query->whereIn('id', $ids);
        };
    }

    private function parseFilters($strFilter) {

        // sample strFilter: [condition1;condition2],condition3,condition4;[condition5;condition6]

        // * first, parse out nested
        $NESTED_FILTER_REGEX = '/(\[|\])/';

        $arrFilters = preg_split($NESTED_FILTER_REGEX, $strFilter, -1, PREG_SPLIT_NO_EMPTY);

        /*
            result example:
            [
                "condition1;condition2",
                ",condition3,condition4;",
                "condition5;condition6",
            ]
        */

        // * next, parse Filters
        $LOGICAL_OPERATORS_REGEX = '/(,|;)/';

        $filters = [];
        foreach($arrFilters as $strData) {

            $isNested = !in_array($strData[0], [',',';']); // string DOES NOT begin with an operational character (, or ;) means it's a nested filter
            $filter = preg_split($LOGICAL_OPERATORS_REGEX, $strData, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

            if ( $isNested ) {
                $filters[] = $filter;
            }
            else {
                $filters = array_merge($filters, $filter);
            }
        }

        /*
            result example:
            [
                [
                    "condition1",
                    ";",
                    "condition2"
                ],
                ",",
                "condition3",
                ",",
                "condition4",
                ";",
                [
                    "condition5",
                    ";",
                    "condition6"
                ]
            ]
        */

        return $filters;
    }

    private function parseCondition($data) {

        $COMPARISON_OPERATORS = [
            '>=', '>', '<=', '<',
            '!=', '=', '!~', '~'
        ];
        $COMPARISON_OPERATORS_REGEX = '/('. implode('|', $COMPARISON_OPERATORS) .')/';

        // - $compareFrom may be either a field or relationship
        $condition = preg_split($COMPARISON_OPERATORS_REGEX, $data, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        list($compareFrom, $operator, $compareTo) = array_pad($condition, 3, null);

        $this->validateCondition($compareFrom, $operator, $compareTo);

        $comparisonType = $this->getComparisonType($compareFrom);

        return [ $compareFrom, $operator, $compareTo, $comparisonType ];

    }

    private function getLogicalOperator($data) {

        switch ($data) {
            case ';': $operator = 'and'; break;
            case ',': $operator = 'or';  break;
            default:  $operator = false;
        }

        return $operator;
    }

    private function getComparisonType($value) {

        if (in_array($this->formatField($value), $this->resourceFields)) {
            return 'field';
        }
        else {

            $relationship = explode('.', $value)[0];

            if (in_array($relationship, array_keys($this->resourceRelationships)) ) {
                return 'relationship';
            }
            else {
                abort(400, "Filter [$value] is neither a field or relationship of {$this->resourceType}");
            }
        }
    }

    private function formatWhereStr($operator) {
        return $operator == 'and' ? 'where' : 'orWhere';
    }

    private function formatField($field) {
        return str_replace('-', '_', $field);
    }

    private function validateCondition($compareFrom, $operator, $compareTo) {

        if (is_null($compareFrom)) {
            $errMsg = "Missing comparison statement";
        }
        else if (is_null($operator)) {
            $errMsg = "Missing operator";
        }
        else if (is_null($compareTo)) {
            $errMsg = "Missing value to be compared from $compareFrom";
        }

        if (isset($errMsg)) {
            abort(400, "Malformed Complex Filter: $errMsg.");
        }
    }
}