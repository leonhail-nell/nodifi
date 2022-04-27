<?php

namespace App\JsonApi\V1\Businesses;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'businesses';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application'   => [],
            'kind'          => [],
            'parent-parts'  => [],
            'child-parts'   => [],
            'addresses'     => [],
            'assets'        => [],
            'expenses'      => [],
            'incomes'       => [],
            'liabilities'   => [],
            'validations'   => 'exclude',
            'commitments'   => 'exclude',
            'flow-statuses' => []
        ]);
    }
}
