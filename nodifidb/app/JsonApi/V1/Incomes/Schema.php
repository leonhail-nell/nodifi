<?php

namespace App\JsonApi\V1\Incomes;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'incomes';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => [],
            'kind'        => [],
            'businesses'  => [],
            'people'      => [],
            'address'     => [],
            'assets'      => [],
            'validations' => 'exclude',
            'aux-incomes'      => [
                self::DATA => function () use ($resource) {
                    
                    dd($resource->auxIncomes()->get());
                    
                    return $resource->auxIncomes()->get();
                },
            ],
        ]);
    }
}
