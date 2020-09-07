<?php

namespace App\JsonApi\V1\Flows;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'flows';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'steps' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->steps;
                },
            ],
            'statuses' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->statuses;
                },
            ],
            'step-statuses' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->stepStatuses;
                },
            ],
            'validation-rules' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->validationRules;
                },
            ],
            'fields' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->fields;
                },
            ],
        ];
    }
}
