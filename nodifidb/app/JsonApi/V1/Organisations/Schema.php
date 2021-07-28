<?php

namespace App\JsonApi\V1\Organisations;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'organisations';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([

            'themes' => [
                self::DATA => function () use ($resource) {
                    return $resource->themes;
                },
            ],

            'groups' => [
                self::DATA => function () use ($resource) {
                    return $resource->groups;
                },
            ],

            'users' => [
                self::DATA => function () use ($resource) {
                    $users = Resources::filterToLevel('users', $resource->users());
                    return $users ? $users->get() : [];
                },
            ],

            'user-setting' => [
                self::DATA => function () use ($resource) {
                    return $resource->userSetting;
                },
            ],
        ]);
    }
}
