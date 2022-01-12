<?php

namespace App\JsonApi\V1\Events;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'events';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'event-logs' => 'exclude',
        ]);
    }
}
