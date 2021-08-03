<?php

namespace App\JsonApi\V1\Expenses;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'expenses';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'businesses'  => array(),
            'people'      => array(),
            'address'     => array(),
            'assets'      => array(),
            'liabilities' => array(),
            'kind'        => array(),
            'validations' => [
                self::DATA => function () use ($resource) {
                    return $resource->validations()->get();
                },
            ],
        ]);
    }
}
