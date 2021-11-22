<?php

namespace App\JsonApi\V1\AuxPlentiLoans;

use App\JsonApi\V1\BaseSchema;
use App\Models\Application\AuxPlentiLoan;

class Schema extends BaseSchema
{
    protected $resourceType = 'aux-plenti-loans';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'loan'        => array(),
            'validations' => 'exclude',
        ]);
    }
}
