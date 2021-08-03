<?php

namespace App\JsonApi\V1\Fields;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'fields';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'validation-rules' => 'exclude',
            'flows'            => 'exclude',
            'validations'      => 'exclude',
        ]);
    }
}
