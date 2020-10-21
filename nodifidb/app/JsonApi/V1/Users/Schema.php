<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'users';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'created-applications' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->createdApplications;
                },
            ],
            'applications' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->applications;
                },
            ],
            'role' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->role;
                },
            ],
            'groups' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->groups;
                },
            ],
            'organisation' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->organisation;
                },
            ]
        ];
    }
}
