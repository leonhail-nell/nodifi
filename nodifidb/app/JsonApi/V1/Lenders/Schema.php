<?php

namespace App\JsonApi\V1\Lenders;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'lenders';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'lender-quote-algorithms' => [],
            'lender-submissions' => 'exclude',
        ]);
    }
}
