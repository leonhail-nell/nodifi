<?php

namespace App\JsonApi\V1\Roles;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseSchema;
use Illuminate\Support\Facades\Auth;

class Schema extends BaseSchema
{
    protected $resourceType = 'roles';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'users' => [
                self::DATA => function () use ($resource) {
                    $users = Resources::filterToLevel('users', $resource->users());
                    return $users ? $users->get() : [];
                },
            ],
            'assignees' => array(),
            'assigners' => array(),
        ]);
    }
}
