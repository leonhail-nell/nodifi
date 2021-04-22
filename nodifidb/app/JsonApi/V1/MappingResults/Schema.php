<?php

namespace App\JsonApi\V1\MappingResults;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'mapping-results';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'application' => [
                self::DATA => function () use ($resource) {
                    return $resource->application;
                },
            ],
            'mapping' => [
                self::DATA => function () use ($resource) {
                    return $resource->mapping;
                },
            ]
        ]);
    }
}
