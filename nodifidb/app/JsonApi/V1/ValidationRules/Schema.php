<?php

namespace App\JsonApi\V1\ValidationRules;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'validation-rules';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'field' => array(),
            'flows' => 'exclude',
            'validations' => 'exclude',
        ]);
    }
}
