<?php

namespace App\JsonApi\V1\Spaces;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'spaces';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'layouts' => array(),
            'blocks'  => 'exclude',
        ]);
    }
}
