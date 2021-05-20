<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\Console;
use App\Http\Helpers\Tests\CommonHelpers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Resources
{
    const CORE = ['users', 'roles', 'organisations', 'groups'];
    const FAM = [
        'addresses', 'assets', 'boxes',
        'businesses', 'expenses', 'incomes', 'liabilities',
        'loans', 'locations', 'occupancies', 'parts',
        'people', 'purchases', 'references', 'bids', 'bid-lenders',
        'leads'
    ];

    const FAM_SYSTEM = [
        'subs', 'user-settings', 'mapping-results', 'file-notes'
    ];

    const FAM_REFERENCE = [
        'fields', 'kinds', 'themes',
        'validation-rules', 'visas'
    ];
    const FLEX = [
        'blocks', 'components', 'flows',
        'layouts', 'settings', 'spaces', 'steps', 'subscriptions',
    ];

    static function getConfig($name)
    {
        $configPath = "models.tenants.$name";
        $config = config($configPath);

        if (!isset($config)) {
            dd("Resource [$name] not found in config. Please check model.php file.");
        }

        return $configPath;
    }

    static function getClass($name, $shorthand = false)
    {
        $class = config(self::getConfig($name) . ".class");

        if (!isset($class)) {
            dd("Model Class for [$name] not found in config. Please check model.php file.");
        }

        if ($shorthand) {
            $class = explode('\\', $class);
            $class = $class[count($class) - 1];
        }

        return $class;
    }

    static function getForeignKey($name)
    {
        $foreignKey = config(self::getConfig($name) . ".foreign_key");

        if (!isset($foreignKey)) {
            dd("Model Foreign Key for [$name] not found in config. Please check model.php file.");
        }

        return $foreignKey;
    }

    static function getReferencePrefix($name) {
        return config(self::getConfig($name) . ".reference_prefix");
    }

    static function getModel($name) {
        $model = self::getClass($name);

        return new $model;
    }

    static function getRelated($name)
    {
        $model = self::getModel($name);

        return $model->getRelated();
    }

    static function getSchemaFields($name, $exludeIdFields = true)
    {
        $model = self::getModel($name);
        $fields = $model->getCasts();

        $exclude = self::getClass($name)::$excludeFromSchemaAttributes ?? [];

        if ($exludeIdFields)
        {
            $exclude = array_merge($exclude, self::getFkFields($name));
            $exclude[] = 'id';
        }

        // special exclusion
        if ($name == 'calculations') {
            foreach ($exclude as $key => $value) {
                if ($value == 'primary_applicant_id') {
                    unset($exclude[$key]);
                }
            }
        }

        $fields = array_filter($fields, function($field) use ($exclude) {
            return !in_array($field, $exclude);
        }, ARRAY_FILTER_USE_KEY);

        return $fields;
    }

    static function getTable($name) {
        return self::getModel($name)->getTable();
    }

    static function getResourceFromRelationship($resource, $relationship)
    {
        $resourceInstance = self::getModel($resource);
        $classBasename = class_basename($resourceInstance->{$relationship}()->getRelated());
        $relatedResource = strtolower(Str::plural($classBasename));

        return $relatedResource;
    }

    static function getFieldName($name, $field)
    {
        $table = self::getTable($name);

        // Check if Table Has the field
        if (!in_array($field, self::getTableColumns($name))) {
            Console::alert("Field [$field] not found in table [$table]"); die();
        }

        return $field;
    }

    static function getTableColumns(String $name, $blacklist = null)
    {
        $columns = Schema::getColumnListing(self::getTable($name));

        if (isset($blacklist))
        {
            if (is_callable($blacklist)) {
                $filterFn = $blacklist;
            }
            else {
                $filterFn = function($column) use ($blacklist) {
                    // return columns that are NOT in blacklist2
                    return !in_array($column, $blacklist);
                };
            }

            $columns = array_filter($columns, $filterFn);
        }

        return array_values($columns);
    }

    static function getRelatedAliases($resource)
    {
        $related = self::getRelated($resource);

        $aliases = [];
        foreach($related as $resource => $alias) {
            $path = is_null($alias) ? $resource : $alias;

            $aliases[$path] = $resource;
        }

        return $aliases;
    }

    static function getFkFields($resource)
    {
        return self::getTableColumns($resource, function($field) {
            $lastThreeChars = substr($field, -3);
            return $lastThreeChars === '_id';
        });
    }

    static function getRandomRecords($resource, $filter = [], $count = 1, $min = 1)
    {
        $resourceClass = self::getClass($resource);

        $randomIds = CommonHelpers::randomize($resourceClass::pluck('id')->toArray(), $count, null, $min);

        $records = $resourceClass::whereIn('id', $randomIds)->get()->all();

        return $count == 1 ? array_pop($records) : $records;
    }

    static function filterToLevel($resource, $query)
    {
        $authUser = Auth::user();
        $hasBasePermissions = function ($action, $level = null) use ($resource) {
            return self::hasBasePermissions($action, $resource, $level);
        };

        /**
         * note:
         * * if user can read all records of a resource, do not filter out
         */
        if ($authUser && $authUser->canRead('all', $resource)) {
            return $query;
        }

        $class = self::getClass($resource);

        if (method_exists($class, 'filterToLevel')) {
            $query = $class::filterToLevel($authUser, $query, $hasBasePermissions);
        }

        return $query ?? null;
    }

    static function hasBasePermissions($action, $resource, $level = null) {
        return self::getClass('roles')::basePermissions($action, $resource, $level)->exists();
    }
}
