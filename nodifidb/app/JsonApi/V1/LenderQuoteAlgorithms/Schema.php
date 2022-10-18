<?php

namespace App\JsonApi\V1\LenderQuoteAlgorithms;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'lender-quote-algorithms';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'lender' => [],
        ]);
    }
}
