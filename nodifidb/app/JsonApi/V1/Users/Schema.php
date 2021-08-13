<?php

namespace App\JsonApi\V1\Users;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'users';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'created-applications' => [
                self::DATA => function () use ($resource) {
                    return Resources::filterToLevel('applications', $resource->createdApplications())->get();
                },
            ],
            'applications' => [
                self::DATA => function () use ($resource) {
                    return Resources::filterToLevel('applications', $resource->applications())->get();
                },
            ],
            'roles' => [
                self::DATA => function () use ($resource) {
                    return $resource->roles()->get();
                },
            ],
            'groups' => [
                self::DATA => function () use ($resource) {
                    return $resource->groups()->get();
                },
            ],
            'organisation' => [
                self::DATA => function () use ($resource) {
                    return $resource->organisation()->first();
                },
            ],
            'user-setting' => [
                self::DATA => function () use ($resource) {
                    return $resource->userSetting()->first();
                },
            ],
            'quote-settings' => [
                self::DATA => function () use ($resource) {
                    return $resource->quoteSettings()->get();
                },
            ],
        ]);
    }
}
