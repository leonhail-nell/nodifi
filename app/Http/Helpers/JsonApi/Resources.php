<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\CommonHelpers;
use App\Http\Helpers\Console;
use App\Role;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;

class Resources
{
    const CORE = ['users', 'roles', 'organisations', 'groups'];

    const FAM = [
        'addresses', 'assets', 'boxes',
        'businesses', 'expenses', 'incomes', 'liabilities',
        'loans', 'locations', 'occupancies', 'parts',
        'people', 'purchases', 'references', 'bids', 'bid-lenders',
        'leads', 'assister-submissions', 'lender-submissions',
    ];

    const FAM_SYSTEM = [
        'subs', 'user-settings', 'mapping-results',
    ];

    const FAM_REFERENCE = [
        'fields', 'kinds', 'themes',
        'validation-rules', 'visas', 'assisters',
        'lenders', 'lender-quote-algorithms',
    ];

    const FAM_FIXED = [
        'commitments', 'file-notes',
    ];

    const FLEX = [
        'blocks',
        'components',
        'flows',
        'layouts',
        'settings',
        'spaces',
        'steps',
        'subscriptions',
    ];

    public static function getConfig($name)
    {
        $configPath = "models.tenants.{$name}";
        $config = config($configPath);

        if (! isset($config) && ! App::runningUnitTests()) {
            dd("Resource [{$name}] not found in config. Please check model.php file.");
        }

        return $configPath;
    }

    public static function getClass($resource, $shorthand = false)
    {
        if (blank($class = config("models.tenants.{$resource}.class"))) {
            throw new RuntimeException("Model `{$resource}` not found in model configuration.");
        }

        return $shorthand ? class_basename($class) : $class;
    }

    public static function getForeignKey($name)
    {
        $foreignKey = config(self::getConfig($name).'.foreign_key');

        if (! isset($foreignKey)) {
            dd("Model Foreign Key for [{$name}] not found in config. Please check model.php file.");
        }

        return $foreignKey;
    }

    public static function getReferencePrefix($name)
    {
        return config(self::getConfig($name).'.reference_prefix');
    }

    public static function getModel($name): Model
    {
        return with(self::getClass($name), fn ($model) => new $model());
    }

    public static function getRelated($name)
    {
        $model = self::getModel($name);

        return $model->getRelated();
    }

    public static function getSchemaFields($name, $exludeIdFields = true)
    {
        $model = self::getModel($name);
        $fields = $model->getCasts();

        $exclude = self::getClass($name)::$excludeFromSchemaAttributes ?? [];

        if ($exludeIdFields) {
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

        $fields = array_filter($fields, function ($field) use ($exclude) {
            return ! in_array($field, $exclude);
        }, ARRAY_FILTER_USE_KEY);

        return $fields;
    }

    public static function getTable($name)
    {
        return self::getModel($name)->getTable();
    }

    public static function getResourceFromRelationship($resource, $relationship)
    {
        $resourceInstance = self::getModel($resource);
        $classBasename = class_basename($resourceInstance->{$relationship}()->getRelated());
        $relatedResource = strtolower(Str::plural($classBasename));

        return $relatedResource;
    }

    public static function getFieldName($name, $field)
    {
        $table = self::getTable($name);

        // Check if Table Has the field
        if (! in_array($field, self::getTableColumns($name))) {
            Console::alert("Field [{$field}] not found in table [{$table}]");

            exit();
        }

        return $field;
    }

    public static function getTableColumns(string $name, $blacklist = null)
    {
        $columns = Cache::remember(
            sprintf('%s:columns', $table = self::getTable($name)),
            Date::now()->addMinutes(5),
            fn () => Schema::getColumnListing($table)
        );

        if (isset($blacklist)) {
            if (is_callable($blacklist)) {
                $filterFn = $blacklist;
            } else {
                $filterFn = function ($column) use ($blacklist) {
                    // return columns that are NOT in blacklist2
                    return ! in_array($column, $blacklist);
                };
            }

            $columns = array_filter($columns, $filterFn);
        }

        return array_values($columns);
    }

    public static function getRelatedAliases($resource)
    {
        return cache()->remember(
            "{$resource}:related",
            Date::now()->addMinutes(5),
            fn () => collect(self::getRelated($resource))->mapWithKeys(fn ($alias, $relationship) => [
                $alias ?: $relationship => $relationship,
            ])->all()
        );
    }

    public static function getFkFields($resource)
    {
        return self::getTableColumns($resource, function ($field) {
            $lastThreeChars = substr($field, -3);

            return $lastThreeChars === '_id';
        });
    }

    public static function getRandomRecords($resource, $filter = [], $count = 1, $min = 1)
    {
        $resourceClass = self::getClass($resource)::query()->when($filter, fn ($q) => $q->where($filter));

        $randomIds = CommonHelpers::randomize($resourceClass->pluck('id')->toArray(), $count, null, $min);

        $records = $resourceClass->whereIn('id', $randomIds)->get()->all();

        return $count == 1 ? array_pop($records) : $records;
    }

    public static function hasBasePermissions($action, $resource, $level = null)
    {
        return Role::basePermissions($action, $resource, $level)->exists();
    }

    public static function __callStatic($name, $arguments)
    {
        return static::getModel($name, ...$arguments);
    }
}
