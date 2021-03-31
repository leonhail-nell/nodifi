<?php

namespace App\JsonApi\V1\FlowStatuses;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'flow-statuses';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'application' => [
                self::DATA => function () use ($resource) {
                    return $resource->application;
                },
            ],
            'flow' => [
                self::DATA => function () use ($resource) {
                    return $resource->flow;
                },
            ],
            'step-statuses' => [
                self::DATA => function () use ($resource) {
                    return $resource->stepStatuses;
                },
            ],
        ]);
    }
}
