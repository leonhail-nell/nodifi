<?php

namespace App\JsonApi\V1\Blocks;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'blocks';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'settings' => [
                self::DATA => function () use ($resource) {
                    return $resource->settings;
                },
            ],
            'step' => [
                self::DATA => function () use ($resource) {
                    return $resource->step;
                },
            ],
            'component' => [
                self::DATA => function () use ($resource) {
                    return $resource->component;
                },
            ],
            'space' => [
                self::DATA => function () use ($resource) {
                    return $resource->space;
                },
            ],
            'subscriptions' => [
                self::DATA => function () use ($resource) {
                    return $resource->subscriptions;
                },
            ],
        ]);
    }
}
