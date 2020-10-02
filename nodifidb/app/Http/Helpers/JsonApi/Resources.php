<?php

namespace App\Http\Helpers\JsonApi;

use App\Http\Helpers\Console;
use App\Http\Helpers\GroupTenantHelpers;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;
use CloudCreativity\LaravelJsonApi\Document\Error;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;
use Neomerx\JsonApi\Exceptions\JsonApiException;
use Illuminate\Support\Facades\Schema;

class Resources
{
    protected $groupIds = [];

    public function __construct()
    {
        if(request()->user() && isset(request()->user()->groups)) {
            $this->groupIds = request()->user()->groups()->get()->map(function($item, $key) {
                return $item->id;
            })->toArray();
        }
    }

    public function groupedResult($query, $model)
    {
        if(count($this->groupIds) > 0) {
            $query = $this->query($query, $model, $this->groupIds);
        }

        return $query;
    }

    private function query($query, $model, $groupIds)
    {
        if($model instanceof Application)
            $query = $query->whereIn('group_id', $groupIds);
        elseif($model instanceof User)
            $query = $query->whereHas('groups', function($q) use ($groupIds) { $q->whereIn('group_id', $groupIds); });
        elseif($model instanceof Group)
            $query = $query->whereIn('id', $groupIds);

        return $query;
    }

    /*
     *  For Validations of POST, PATCH and DELETE
     * */

    public function validateGroup(ResourceObject $resource)
    {
        $relGroups = collect($resource->getRelationships()['groups']['data'])->map(function ($group) {
            return (integer) $group['id'];
        });

        // Make sure a role exists before we retrieve it. This may not be
        // needed once the API validation component is complete.
        $role = '';
        if (request() &&
            request()->user() &&
            request()->user()->role &&
            request()->user()->role->name) {
                $role = request()->user()->role->name;
        }

        if($role !== 'tenant_manager') {
            foreach($relGroups as $rg) {
                if(!in_array($rg, $this->groupIds)) {
                    $error = Error::create([
                        'title' => 'Unprocessable Entity',
                        'detail' => 'Invalid group resource relationship(s).',
                        'status' => 422
                    ]);

                    throw new JsonApiException($error, 422);
                }
            }
        }
    }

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

        $fields = array_filter($fields, function($field) use ($exclude) {
            return !in_array($field, $exclude);
        }, ARRAY_FILTER_USE_KEY);

        return $fields;
    }

    static function getTable($name) {
        return self::getModel($name)->getTable();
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

    static function getRandomRecords($resource, $filter = [], $count = 1)
    {
        $resourceClass = self::getClass($resource);

        $records = $resourceClass::where($filter)->get();

        $randomRecords = CommonHelpers::randomize($records, $count);

        return $count == 1 ? array_pop($randomRecords) : $randomRecords;
    }
}
