<?php

namespace App\JsonApi\V1\References;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'references';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application'  => array(),
            'kind'         => array(),
            'parent-parts' => array(),
            'address'      => array(),
            'validations' => 'exclude',
        ]);
    }
}
