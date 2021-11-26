<?php

namespace App\JsonApi\V1\TermGroups;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'term-groups';

    
    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'terms'      => [
                self::DATA => function () use ($resource) {
                    return $resource->terms()->get();
                },
            ],
        ]);
    }
    
}
