<?php

namespace App\JsonApi\V1\Roles;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'roles';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'users'       => 'exclude',
            'permissions' => 'hide',
            'assignees'   => 'hide',
            'assigners'   => 'hide',
        ]);
    }
}
