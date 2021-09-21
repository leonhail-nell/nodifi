<?php

namespace App\JsonApi\V1\Steps;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'steps';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'blocks'   => array(),
            'flow'     => array(),
            'layout'   => array(),
            'statuses' => 'exclude',
        ]);
    }
}
