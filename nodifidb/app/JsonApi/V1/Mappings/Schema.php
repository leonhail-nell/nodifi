<?php

namespace App\JsonApi\V1\Mappings;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'mappings';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'software' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->software;
                },
            ],
            [
            'mapping-results' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->mappingResults()->get();
                },
            ]
        ];
    }
}
