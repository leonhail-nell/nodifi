<?php

namespace App\JsonApi\V1\Expenses;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'expenses';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'kind'        => array(),
            'businesses'  => array(),
            'people'      => array(),
            'address'     => array(),
            'assets'      => array(),
            'liabilities' => array(),
            'validations' => 'exclude',
        ]);
    }
}
