<?php

namespace App\JsonApi\V1\Spaces;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'spaces';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'blocks' => [
                self::DATA => function () use ($resource) {
                    return $resource->blocks;
                },
            ],
            'layouts' => [
                self::DATA => function () use ($resource) {
                    return $resource->layouts;
                },
            ],
        ]);
    }
}
