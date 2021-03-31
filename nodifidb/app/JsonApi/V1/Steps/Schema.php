<?php

namespace App\JsonApi\V1\Steps;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'steps';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'blocks' => [
                self::DATA => function () use ($resource) {
                    return $resource->blocks;
                },
            ],
            'flow' => [
                self::DATA => function () use ($resource) {
                    return $resource->flow;
                },
            ],
            'layout' => [
                self::DATA => function () use ($resource) {
                    return $resource->layout;
                },
            ],
            'statuses' => [
                self::DATA => function () use ($resource) {
                    return $resource->statuses;
                },
            ],
        ]);
    }
}
