<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'users';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'user-setting'         => array(),
            'roles'                => array(),
            'groups'               => array(),
            'quote-settings'       => 'exclude',
            'created-applications' => 'exclude',
            'applications'         => 'exclude',
            'committed-commitments' => 'exclude',
            'committer-commitments' => 'exclude',
            //'preference'           => array(),
            'event-logs'           => 'exclude'
        ]);
    }
}
