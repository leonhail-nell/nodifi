<?php

namespace App\JsonApi\V1\AuxNowFinanceExpenses;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'aux-now-finance-expenses';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'expense'     => array(),
            'validations' => 'exclude',
        ]);
    }
}
