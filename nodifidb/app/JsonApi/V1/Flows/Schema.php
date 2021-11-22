<?php

namespace App\JsonApi\V1\Flows;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'flows';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'steps'            => array(),
            'statuses'         => 'exclude',
            'step-statuses'    => 'exclude',
            'validation-rules' => array(),
            'fields'           => array(),
            'event-logs'       => 'exclude'
        ]);
    }
}
