<?php

namespace App\JsonApi\V1\Incomes;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'incomes';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'kind'        => array(),
            'businesses'  => array(),
            'people'      => array(),
            'address'     => array(),
            'assets'      => array(),
            'validations' => 'exclude',
            'aux-incomes'      => [
                self::DATA => function () use ($resource) {
                    return $resource->auxIncomes()->get();
                },
            ],
        ]);
    }
}
