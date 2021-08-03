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
            'incomes'      => array(),
            'assets'       => array(),
            'liabilities'  => array(),
            'expenses'     => array(),
            'occupancies'  => array(),
            'parent-parts' => array(),
            'kind'         => array(),
            'validations' => [
                self::DATA => function () use ($resource) {
                    return $resource->validations()->get();
                },
            ],
            // ! [FLEX1-569]
            // 'parent-loans' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->parentLoans;
            //     },
            // ],
            // 'parent-businesses' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->parentBusinesses;
            //     },
            // ],
        ]);
    }
}
