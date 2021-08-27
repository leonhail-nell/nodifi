<?php

namespace App\JsonApi\V1\StepStatuses;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'step-statuses';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'flow-status' => array(),
            'step'        => array(),
            // ! see note on model

            // 'flow' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->flow;
            //     },
            // ],
            // 'application' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->application;
            //     },
            // ],
        ]);
    }
}
