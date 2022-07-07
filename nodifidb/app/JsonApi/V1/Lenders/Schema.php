<?php

namespace App\JsonApi\V1\Lenders;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'lenders';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'lender-quote-algorithms' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->lenderQuoteAlgorithms()->get();
                },
            ],
        ];
    }
}
