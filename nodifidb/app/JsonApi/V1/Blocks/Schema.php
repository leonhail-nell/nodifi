<?php

namespace App\JsonApi\V1\Blocks;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'blocks';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'settings' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->settings;
                },
            ],
            'step' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->step;
                },
            ],
            'component' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->component;
                },
            ],
            'space' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->space;
                },
            ],
            'subscriptions' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->subscriptions;
                },
            ],
        ];
    }
}
