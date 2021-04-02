<?php

namespace App\JsonApi\V1\Settings;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'settings';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'block' => [
                self::DATA => function () use ($resource) {
                    return $resource->block;
                },
            ],
        ]);
    }
}
