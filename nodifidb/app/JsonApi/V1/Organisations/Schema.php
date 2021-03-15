<?php

namespace App\JsonApi\V1\Organisations;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'organisations';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'themes' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->themes;
                },
            ],

            'users' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    $users = Resources::filterToLevel('users', $resource->users());
                    return $users ? $users->get() : [];
                },
            ],

            'user-setting' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->userSetting;
                },
            ],
        ];
    }
}
