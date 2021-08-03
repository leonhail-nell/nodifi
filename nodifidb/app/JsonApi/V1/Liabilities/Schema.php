<?php

namespace App\JsonApi\V1\Liabilities;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'liabilities';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'kind'        => array(),
            'businesses'  => array(),
            'people'      => array(),
            'assets'      => array(),
            'expenses'    => array(),
            'validations' => 'exclude',
        ]);
    }
}
