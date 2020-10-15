<?php

namespace App\JsonApi\V1\Themes;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'themes';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'organisation' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->organisation;
                },
            ],

            'groups' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->groups;
                },
            ]
        ];
    }
}
