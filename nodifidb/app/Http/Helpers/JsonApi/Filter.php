<?php

namespace App\Http\Helpers\JsonApi;

abstract class Filter
{
    protected $query;

    protected $resourceClass;

    protected $resourceFields;

    protected array $resourceRelationships;

    protected $resourceType;

    public function __construct($resourceType, $query = null)
    {
        $this->resourceType = $resourceType;
        $this->resourceClass = Resources::getClass($resourceType);
        $this->resourceFields = Resources::getTableColumns($resourceType);
        $this->resourceRelationships = Resources::getRelatedAliases($resourceType);

        $this->query = $query;
    }

    abstract public function run();
}
