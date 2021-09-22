<?php

namespace App\Http\Helpers\JsonApi;

abstract class Filter {

    protected $resourceType, $resourceClass, $resourceFields, $query;

    public function __construct($resourceType, $query = null) {

        $this->resourceType          = $resourceType;
        $this->resourceClass         = Resources::getClass($resourceType);
        $this->resourceFields        = Resources::getTableColumns($resourceType);
        $this->resourceRelationships = Resources::getRelatedAliases($resourceType);

        $this->query = $query ?? $this->resourceClass::all();
    }

    abstract function run();
}