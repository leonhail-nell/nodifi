<?php

namespace App\JsonApi\V1\Assets;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'assets';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'address'     => array(),
            'application' => array(),
            'businesses'  => array(),
            'expenses'    => array(),
            'incomes'     => array(),
            'liabilities' => array(),
            'people'      => array(),
            'kind'        => array(),
            'validations' => [
                self::DATA => function () use ($resource) {
                    return $resource->validations()->get();
                },
            ],
        ]);
    }
}
