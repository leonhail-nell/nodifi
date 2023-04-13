<?php

namespace App\JsonApi\V1\Assisters;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'assisters';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'assister-submissions' => 'exclude',
        ]);
    }
}
