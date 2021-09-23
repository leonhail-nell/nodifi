<?php

namespace App\JsonApi\V1\Parts;

use App\JsonApi\V1\BaseSchema;
use App\Models\Application\Part;

class Schema extends BaseSchema
{
    protected $resourceType = 'parts';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'kind'        => array(),
            'parent'      => array(),
            'child'       => array(),
            'validations' => 'exclude',
        ]);
    }
}
