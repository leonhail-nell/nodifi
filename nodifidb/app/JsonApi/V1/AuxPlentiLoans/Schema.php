<?php

namespace App\JsonApi\V1\AuxPlentiLoans;

use App\JsonApi\V1\BaseSchema;
use App\Models\Application\AuxPlentiLoan;

class Schema extends BaseSchema
{
    protected $resourceType = 'aux-plenti-loans';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'source' => [
                self::DATA => function () use ($resource) {
                    // NOTE: This will depend to Laravel instead of JSON API Package because in the package, if its morphTo relationship, the data will be placed to $resource attribute with "able" suffix.
                    return (AuxPlentiLoan::find($resource->id)->source) ? $resource->source()->first() : null;
                },
            ],
            'validations' => 'exclude',
        ]);
    }
}
