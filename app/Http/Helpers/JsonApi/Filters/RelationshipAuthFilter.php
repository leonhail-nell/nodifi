<?php

namespace App\Http\Helpers\JsonApi\Filters;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Facades\Auth;

class RelationshipAuthFilter
{
    private $filteredRecords;

    private $query;

    private $queryType;

    private $records;

    private $relationship;

    private $resource;

    private $unfilteredRecords;

    public function __construct($resource, $relationship)
    {
        $this->query = $resource->$relationship;
        $this->queryType = $this->getQueryType();

        $this->filteredRecords = collect([]);
        $this->unfilteredRecords = collect([]);
        $this->resource = $resource;
        $this->relationship = $relationship;
    }

    public function run()
    {
        $authUser = Auth::user();
        $relationshipClass = $this->getRelationshipClass();
        $relationshipType = $this->getRelationshipType($relationshipClass);

        if (! $this->hasRecords() ||
             ! method_exists($relationshipClass, 'allAccessible') ||
             $this->hasPermission($authUser, $relationshipType)) {
            $this->records = $this->query;

            return;
        }

        $accessibleRecords = $relationshipClass::allAccessible($authUser);

        $this->unfilteredRecords = $this->queryType == 'hasOne' ? collect([$this->query]) : $this->query;
        $this->filteredRecords = $this->unfilteredRecords->whereIn('id', $accessibleRecords->pluck('id')->toArray());

        $this->records = $this->queryType == 'hasOne' ? $this->filteredRecords->first() : $this->filteredRecords;
    }

    public function isFiltered()
    {
        return $this->filteredRecords->count() !== $this->unfilteredRecords->count();
    }

    public function getRecords()
    {
        return $this->records;
    }

    protected function hasRecords()
    {
        if ($this->queryType == 'hasMany') {
            return $this->query->isNotEmpty();
        }

        if ($this->queryType == 'hasOne') {
            return ! is_null($this->query);
        }
    }

    protected function getQueryType()
    {
        return $this->query instanceof \Illuminate\Database\Eloquent\Collection ? 'hasMany' : 'hasOne';
    }

    protected function getRelationshipClass()
    {
        return get_class($this->resource->{$this->relationship}()->getRelated());
    }

    private function getRelationshipType($relationshipClass)
    {
        $_getModelConfigByClass = function ($model) use ($relationshipClass) {
            return $model['class'] == $relationshipClass;
        };

        $resource = array_keys(array_filter(config('models.tenants'), $_getModelConfigByClass));
        $resource = array_pop($resource);

        return $resource;
    }

    private function hasPermission($user, $resource)
    {
        $hasAllPermissions = $user && $user->hasPermission('read', $resource, 'all');
        $hasBasePermissions = Resources::hasBasePermissions('read', $resource);

        return $hasAllPermissions || $hasBasePermissions;
    }
}
