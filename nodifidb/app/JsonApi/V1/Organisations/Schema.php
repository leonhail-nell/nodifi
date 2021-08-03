<?php

namespace App\JsonApi\V1\Organisations;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'organisations';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'themes' => array(),
            'users' => [
                self::DATA => function () use ($resource) {
                    $users = Resources::filterToLevel('users', $resource->users());
                    return $users ? $users->get() : [];
                },
            ],
            'user-setting' => array(),
        ]);
    }
}
