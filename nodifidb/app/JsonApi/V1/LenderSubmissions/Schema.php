<?php

namespace App\JsonApi\V1\LenderSubmissions;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'lender-submissions';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => [],
            'lender' => [],
            'validations' => 'exclude',
        ]);
    }
}
