<?php

namespace App\Http\Helpers\JsonApi\Filters;

use App\Http\Helpers\JsonApi\Filters\AuthFilter;

class RelationshipAuthFilter extends AuthFilter {

    private $defaultData;
    private $records = null;
    private $relationshipAlias;

    public function __construct($resourceType, $query, $alias, $relationship = null) {

        $this->relationshipAlias = $alias;
        $relationship = $this->getRelationship($query, $alias, $relationship);
        $this->defaultData = $query->$relationship;

        $relatedResourceType = $this->getRelatedResourceType($query->$relationship());

        parent::__construct($relatedResourceType, $query->$relationship());
    }

    public function run() {

        $this->records = $this->defaultData;

        if ( collect($this->defaultData)->isNotEmpty() ) {

            $records = parent::run();

            $this->records = $this->defaultData instanceof \Illuminate\Database\Eloquent\Collection ? $records->get() : $records->first();
        }

        return $this->records;
    }

    public function isFiltered() {

        if ( collect($this->defaultData)->isEmpty() ) return false;

        // debug
        // if ($this->relationshipAlias == 'creator') dd($this->records, $this->defaultData);

        return $this->sanitizedCollect($this->records)->count() < $this->sanitizedCollect($this->defaultData)->count();
    }

    private function sanitizedCollect($data) {
        return collect(array_filter([$data]));
    }

    private function getRelationship($resource, $alias, $relationship) {

        $relationship = $relationship ?? str_replace('-', '', lcfirst(ucwords($alias, '-')));

        if ( !method_exists(get_class($resource), $relationship) ) {
            abort(500, "Relationship does not exist [$relationship]. Check resource schema.");
        }

        return $relationship;
    }

    private function getRelatedResourceType($relatedResource) {

        $relatedClass = get_class($relatedResource->getRelated());

        $_getModelConfigByClass = function($model) use ($relatedClass) {
            return $model['class'] == $relatedClass;
        };

        $resource = array_keys(array_filter(config('models.tenants'), $_getModelConfigByClass));
        $resource = array_pop($resource);

        return $resource;
    }
}