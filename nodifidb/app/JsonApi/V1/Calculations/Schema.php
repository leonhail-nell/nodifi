<?php

namespace App\JsonApi\V1\Calculations;

use App\JsonApi\V1\BaseSchema;
use App\Models\Application\Calculation;

class Schema extends BaseSchema
{
    protected $resourceType = 'calculations';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'application' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->application;
                },
            ]
        ];
    }
}
