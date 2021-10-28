<?php

namespace App\JsonApi\V1\EventLogs;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'event-logs';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'event'       => array(),
            'user'        => array(),
            'group'       => array(),
            'application' => array(),
            'flow'        => array()
        ]);
    }
}
