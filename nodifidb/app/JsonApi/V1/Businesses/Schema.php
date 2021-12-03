<?php

namespace App\JsonApi\V1\Businesses;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'businesses';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application'  => array(),
            'kind'         => array(),
            'parent-parts' => array(),
            'child-parts'  => array(),
            'addresses'    => array(),
            'assets'       => array(),
            'expenses'     => array(),
            'incomes'      => array(),
            'liabilities'  => array(),
            'validations'  => 'exclude',
            'commitments'  => 'exclude'
        ]);
    }
}
