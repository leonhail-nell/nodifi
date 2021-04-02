<?php

namespace App\JsonApi\V1\Subscriptions;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'subscriptions';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'blocks' => [
                self::DATA => function () use ($resource) {
                    return $resource->blocks;
                },
            ],
        ]);
    }
}
