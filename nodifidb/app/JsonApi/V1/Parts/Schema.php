<?php

namespace App\JsonApi\V1\Parts;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'parts';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => [],
            'kind'        => [],
            'parent'      => [],
            'child'       => [],
            'validations' => 'exclude',
        ]);
    }
}
