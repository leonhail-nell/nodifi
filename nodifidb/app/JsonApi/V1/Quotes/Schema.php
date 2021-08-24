<?php

namespace App\JsonApi\V1\Quotes;

use App\JsonApi\V1\BaseSchema;
use App\Models\Application\Quote;

class Schema extends BaseSchema
{
    protected $resourceType = 'quotes';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'source' => [
                self::DATA => function () use ($resource) {
                    // NOTE: This will depend to Laravel instead of JSON API Package because in the package, if its morphTo relationship, the data will be placed to $resource attribute with "able" suffix.
                    return (Quote::find($resource->id)->source) ? $resource->source()->first() : null;
                },
            ],
        ]);
    }
}
