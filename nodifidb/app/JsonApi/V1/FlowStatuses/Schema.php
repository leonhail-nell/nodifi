<?php

namespace App\JsonApi\V1\FlowStatuses;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'flow-statuses';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application'   => array(),
            'flow'          => array(),
            'step-statuses' => array(),
        ]);
    }
}
