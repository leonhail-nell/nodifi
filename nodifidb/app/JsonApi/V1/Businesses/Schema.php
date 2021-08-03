<?php

namespace App\JsonApi\V1\Businesses;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'businesses';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'addresses'    => array(),
            'application'  => array(),
            'assets'       => array(),
            'expenses'     => array(),
            'incomes'      => array(),
            'liabilities'  => array(),
            'parent-parts' => array(),
            'child-parts'  => array(),
            'kind'         => array(),
            'validations' => [
                self::DATA => function () use ($resource) {
                    return $resource->validations()->get();
                },
            ],
            // ! [FLEX1-569]
            // 'people' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->people;
            //     },
            // ],
            // 'businesses' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->businesses;
            //     },
            // ],
            // 'parent-businesses' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->parentBusinesses;
            //     },
            // ],
            // 'parent-loans' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->parentLoans;
            //     },
            // ],
        ]);
    }
}
