<?php

namespace App\JsonApi\V1\QuoteSettings;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'quote-settings';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'creator' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->creator;
                },
            ],
            'quote' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->quote()->get();
                },
            ],
        ];
    }
}
