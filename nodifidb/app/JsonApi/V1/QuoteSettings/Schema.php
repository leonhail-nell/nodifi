<?php

namespace App\JsonApi\V1\QuoteSettings;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'quote-settings';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'owner' => [
                self::DATA => function () use ($resource) {
                    return $resource->owner;
                },
            ],
            'quote' => [
                self::DATA => function () use ($resource) {
                    return $resource->quote()->first();
                },
            ],
        ]);
    }
}
