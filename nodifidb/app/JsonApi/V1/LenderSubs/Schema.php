<?php

namespace App\JsonApi\V1\LenderSubs;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'lender-subs';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'validations' => 'exclude',
        ]);
    }
}
