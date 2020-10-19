<?php

namespace App\JsonApi\V1\Loans;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'loans';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'application' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->application;
                },
            ],
            // ! [FLEX1-569]
            // 'businesses' => [
            //     self::SHOW_SELF => true,
            //     self::SHOW_RELATED => true,
            //     self::DATA => function () use ($resource) {
            //         return $resource->businesses;
            //     },
            // ],
            // 'people' => [
            //     self::SHOW_SELF => true,
            //     self::SHOW_RELATED => true,
            //     self::DATA => function () use ($resource) {
            //         return $resource->people;
            //     },
            // ],
            // 'references' => [
            //     self::SHOW_SELF => true,
            //     self::SHOW_RELATED => true,
            //     self::DATA => function () use ($resource) {
            //         return $resource->references;
            //     },
            // ],
            'child-parts' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->childParts;
                },
            ],
            'kind' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->kind;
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
