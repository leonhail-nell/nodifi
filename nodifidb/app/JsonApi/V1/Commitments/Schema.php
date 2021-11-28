<?php

namespace App\JsonApi\V1\Commitments;

use App\JsonApi\V1\BaseSchema;
use App\Models\Application\Commitment;

class Schema extends BaseSchema
{
    protected $resourceType = 'commitments';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'terms'       => array(),
            'committed-people' => array(),
            'committed-businesses' => array(),
            'committed-users' => array(),
            'committer'   => array()
        ]);
    }
}
