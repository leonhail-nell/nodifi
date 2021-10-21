<?php

namespace App\JsonApi\V1\AuxPlentiIncomes;

use App\JsonApi\V1\BaseSchema;
use App\Models\Application\AuxPlentiIncome;


class Schema extends BaseSchema
{
    protected $resourceType = 'aux-plenti-incomes';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'source' => [
                self::DATA => function () use ($resource) {
                    // NOTE: This will depend to Laravel instead of JSON API Package because in the package, if its morphTo relationship, the data will be placed to $resource attribute with "able" suffix.
                    return (AuxPlentiIncome::find($resource->id)->source) ? $resource->source()->first() : null;
                },
            ],
            'validations' => 'exclude',
        ]);
    }
}
