<?php

namespace App\JsonApi\V1\AuxNowFinanceIncomes;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'aux-now-finance-incomes';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'income'      => array(),
            'validations' => 'exclude',
        ]);
    }
}
