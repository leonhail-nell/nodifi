<?php

namespace App\JsonApi\V1\Groups;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'groups';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'active-theme'          => [],
            'active-email-theme'    => [],
            'organisation'          => [],
            'users'                 => 'exclude',
            'applications'          => 'exclude',
            'themes'                => 'exclude',
            'parent'                => [],
            'children'              => [],
            'event-logs'            => 'exclude',
        ]);
    }
}
