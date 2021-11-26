<?php

namespace App\JsonApi\V1\Terms;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'terms';

    
    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'term-groups'      => [
                self::DATA => function () use ($resource) {
                    return $resource->termGroups()->get();
                },
            ],
        ]);
    }
    
}
