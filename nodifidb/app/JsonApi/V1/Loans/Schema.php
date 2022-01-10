<?php

namespace App\JsonApi\V1\Loans;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'loans';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => [],
            'kind'        => [],
            'child-parts' => [],
            'validations' => 'exclude',
            'aux-loans'   => [
                self::DATA => function () use ($resource) {
                    return $resource->auxLoans()->get();
                },
            ],
        ]);
    }
}
