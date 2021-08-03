<?php

namespace App\JsonApi\V1\Occupancies;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'occupancies';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'address'     => array(),
            'person'      => array(),
            'validations' => 'exclude',
        ]);
    }
}
