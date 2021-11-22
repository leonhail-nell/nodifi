<?php

namespace App\JsonApi\V1\AuxPlentiIncomes;

use App\JsonApi\V1\BaseSchema;
use App\Models\Application\AuxPlentiIncome;


class Schema extends BaseSchema
{
    protected $resourceType = 'aux-plenti-incomes';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'income'      => array(),
            'validations' => 'exclude',
        ]);
    }
}
