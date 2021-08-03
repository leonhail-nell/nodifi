<?php

namespace App\JsonApi\V1\References;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'references';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application'  => array(),
            'address'      => array(),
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
        ]);
    }
}
