<?php

namespace App\JsonApi\V1\People;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'people';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application'  => array(),
            'kind'         => array(),
            'parent-parts' => array(),
            'incomes'      => array(),
            'assets'       => array(),
            'liabilities'  => array(),
            'expenses'     => array(),
            'occupancies'  => array(),
            'validations'  => 'exclude',
            'aux-people'      => [
                self::DATA => function () use ($resource) {
                    return $resource->auxPeople()->get();
                },
            ],
            'commitments' => 'exclude'
        ]);
    }
}
