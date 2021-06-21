<?php

namespace App\Http\Helpers\JsonApi;

use Illuminate\Support\Str;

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
    }

    public function run() {

        foreach($this->filters as $key => $value)
        {
            if ( is_numeric($key) ) {
                $this->complexWhere = 'where';
                $this->filterComplex($value, true);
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

    private function filterComplex($filters, $init = false) {

        $filterData = $this->parseFilters($filters, $init);

        $where = 'where';

        $this->mainQuery->{$this->complexWhere}(function($query) use ($filterData, $where) {

            $this->subQuery = $query;

            foreach($filterData as $data) {

                if ($operator = $this->getLogicalOperator($data)) {
                    $where = $this->formatWhereStr($operator);
                }
                else {
                    list($compareFrom, $operator, $compareTo, $comparisonType) = $this->parseCondition($data);

                    if ($comparisonType == 'field') {
                        $this->filterField($compareFrom, $operator, $compareTo, $where);
                    }
                    else if ($comparisonType == 'relationship') {
                        $this->filterRelationship($compareFrom, $operator, $compareTo, $where);
                    }
                }
            }
        });
    }

    private function parseFilters($data, $init) {

        $LOGICAL_OPERATORS_REGEX = '/(,|;)/';

        if ($init) {

            if (substr($data, 0, 1) != '[' || substr($data, -1, 1) != ']' ) {
                abort(400, "Malformed Complex Filter. Must be enclosed with brackets -> [your-filter(s)]");
            }

            $data = Str::after(Str::beforeLast($data, ']'), '[');
        }

        /**
         * if has nested,
         * 1. recursive call, $this->filterComplex($filter)
         * 2. Get complex where
         * 3. remove filter from data
         * 3. continue
         */

        if (str_contains($data, '[')) {

            if (str_contains($data, ']')) {

                $nestedFilter = Str::after(Str::before($data, ']'), '[');
                $this->filterComplex($nestedFilter);

                $operator           = substr(Str::after($data, "$nestedFilter]"), 0, 1);
                $where              = $this->formatWhereStr($operator);
                $this->complexWhere = $where;

                $data = str_replace("[$nestedFilter]$operator", '', $data);
            }
            else {
                abort(400, "Malformed nested condition. Missing closing bracket (]) from statement.");
            }
        }

        return preg_split($LOGICAL_OPERATORS_REGEX, $data, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
    }

    private function getLogicalOperator($data) {

        switch ($data) {
            case ';': $operator = 'and'; break;
            case ',': $operator = 'or';  break;
            default:  $operator = false;
        }

        return $operator;
    }

    private function formatWhereStr($operator) {
        return $operator == 'and' ? 'where' : 'orWhere';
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

    private function getComparisonType($value) {

        if (in_array($this->formatField($value), $this->resourceFields)) {
            return 'field';
        }
        else {

            $relationship = explode('.', $value)[0];

            if (in_array($relationship, $this->resourceRelationships)) {
                return 'relationship';
            }
            else {
                abort(400, "Filter [$value] is neither a field or relationship of {$this->resourceType}");
            }
        }
    }

    private function filterField($field, $operator, $value, $where) {

        $field = $this->formatField($field);

        if ($value == 'null') {
            $this->filterNullField($operator, $field, $where);
        }
        else {
            $this->subQuery->$where($this->whereFieldFilter($field, $operator, $value));
        }
    }

    private function whereFieldFilter($field, $operator, $value) {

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

    private function filterNullField($operator, $field, $where) {

        if ($operator == '=') {
            $nullWhere = "whereNull";
        }
        else if ($operator == '!=') {
            $nullWhere = "whereNotNull";
        }

        $this->subQuery->$where(function($query) use ($nullWhere, $field) {
            $query->$nullWhere($field);
        });
    }

    private function filterRelationship($relationship, $operator, $value, $where) {

        list($relationship, $field) = array_pad( explode('.', $relationship), 2, null );

        if ($value == 'null') {
            $this->filterNullRelationship($operator, $relationship, $where);
        }
        else {
            if ($field) {

                $field = $this->formatField($field);

                $this->filterRelationshipByField($relationship, $field, $operator, $value, $where);
            }
            else {
                $this->filterRelationshipById($relationship, $value, $where);
            }
        }
    }

    private function filterNullRelationship($operator, $relationship, $where) {

        if ($operator == '=') {
            $nullWhere = "doesntHave";
        }
        else if ($operator == '!=') {
            $nullWhere = "has";
        }

        $ids = $this->resourceClass::$nullWhere($relationship)->pluck('id')->toArray();

        $this->subQuery->$where(function($query) use ($ids) {
            $query->whereIn('id', $ids);
        });
    }

    private function filterRelationshipByField($relationship, $field, $operator, $value, $where) {

        $this->subQuery->$where(function($query) use ($relationship, $field, $operator, $value) {

            $ids = $this->resourceClass::whereHas($relationship,
                $this->whereFieldFilter($field, $operator, $value)
            )->pluck('id')->toArray();

            $query->whereIn('id', $ids);
        });
    }

    private function filterRelationshipById($relationship, $value, $where) {

        $this->subQuery->$where(function($query) use ($relationship, $value) {

            $relationshipIds = explode(',', $value);

            $ids = $this->resourceClass::whereHas($relationship, function($query) use ($relationshipIds) {
                $query->whereIn('id', $relationshipIds);
            })->pluck('id')->toArray();

            $query->whereIn('id', $ids);
        });
    }

    private function formatField($field) {
        return str_replace('-', '_', $field);
    }
}