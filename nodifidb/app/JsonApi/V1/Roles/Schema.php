<?php

namespace App\JsonApi\V1\Roles;

use App\JsonApi\V1\BaseSchema;
use Illuminate\Support\Facades\Auth;

class Schema extends BaseSchema
{
    protected $resourceType = 'roles';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        $relationships = [];

        // admin, tenant-app-manager, tenant-app-viewer
        $higherRoleIds = ['1-1', '2-1', '2-2'];
        if (Auth::user()->roles()->whereIn('id', $higherRoleIds)->exists())
        {
            $relationships['users'] = [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->users;
                },
            ];
        }

        return $relationships;
    }
}
