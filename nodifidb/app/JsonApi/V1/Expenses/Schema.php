<?php

namespace App\JsonApi\V1\Expenses;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'expenses';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => [],
            'kind'        => [],
            'businesses'  => [],
            'people'      => [],
            'address'     => [],
            'assets'      => [],
            'liabilities' => [],
            'validations' => 'exclude',
            'aux-expenses'      => [
                self::DATA => function () use ($resource) {
                    return $resource->auxExpenses()->get();
                },
            ],
        ]);
    }
}
