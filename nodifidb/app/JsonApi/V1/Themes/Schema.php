<?php

namespace App\JsonApi\V1\Themes;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'themes';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'organisation' => [
                self::DATA => function () use ($resource) {
                    return $resource->organisation;
                },
            ],

            'groups' => [
                self::DATA => function () use ($resource) {
                    return $resource->groups;
                },
            ]
        ]);
    }
}
