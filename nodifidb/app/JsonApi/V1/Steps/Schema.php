<?php

namespace App\JsonApi\V1\Steps;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'steps';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'blocks' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->blocks;
                },
            ],
            'flow' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->flow;
                },
            ],
            'layout' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->layout;
                },
            ],
            'step-statuses' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->statuses;
                },
            ],
        ];
    }
}
