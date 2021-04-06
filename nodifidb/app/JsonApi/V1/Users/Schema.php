<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'users';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'created-applications' => [
                self::DATA => function () use ($resource) {
                    return $resource->createdApplications;
                },
            ],
            'applications' => [
                self::DATA => function () use ($resource) {
                    return $resource->applications;
                },
            ],
            'roles' => [
                self::DATA => function () use ($resource) {
                    return $resource->roles;
                },
            ],
            'groups' => [
                self::DATA => function () use ($resource) {
                    return $resource->groups;
                },
            ],
            'organisation' => [
                self::DATA => function () use ($resource) {
                    return $resource->organisation;
                },
            ],
            'user-setting' => [
                self::DATA => function () use ($resource) {
                    return $resource->userSetting;
                },
            ],
            'quote-settings' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->quoteSettings;
                },
            ],
        ]);
    }
}
