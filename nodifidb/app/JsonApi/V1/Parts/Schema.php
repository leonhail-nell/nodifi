<?php

namespace App\JsonApi\V1\Parts;

use App\JsonApi\V1\BaseSchema;
use App\Models\Application\Part;

class Schema extends BaseSchema
{
    protected $resourceType = 'parts';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        // dd(Part::find($resource->id)->parent);
        return [
            'application' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->application;
                },
            ],
            'kind' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->kind;
                },
            ],
            'parent' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    // NOTE: This will depend to Laravel instead of JSON API Package because in the package, if its morphTo relationship, the data will be placed to $resource attribute with "able" suffix.
                    return (Part::find($resource->id)->parent) ? $resource->parent()->first() : null;
                },
            ],
            'child' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    // NOTE: This will depend to Laravel instead of JSON API Package because in the package, if its morphTo relationship, the data will be placed to its $resource attribute with "able" suffix.
                    return (Part::find($resource->id)->child) ? $resource->child()->first() : null;
                },
            ],
            'validations' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->validations()->get();
                },
            ],
        ];
    }
}
