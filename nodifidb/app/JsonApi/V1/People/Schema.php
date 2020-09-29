<?php

namespace App\JsonApi\V1\People;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'people';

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
            'addresses' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->addresses;
                },
            ],
            'incomes' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->incomes;
                },
            ],
            'assets' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->assets;
                },
            ],
            'liabilities' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->liabilities;
                },
            ],
            'expenses' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->expenses;
                },
            ],
            'occupancies' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->occupancies;
                },
            ],
            'references' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->references;
                },
            ],
            // ! [FLEX1-569]
            // 'parent-loans' => [
            //     self::SHOW_SELF => true,
            //     self::SHOW_RELATED => true,
            //     self::DATA => function () use ($resource) {
            //         return $resource->parentLoans;
            //     },
            // ],
            // 'parent-businesses' => [
            //     self::SHOW_SELF => true,
            //     self::SHOW_RELATED => true,
            //     self::DATA => function () use ($resource) {
            //         return $resource->parentBusinesses;
            //     },
            // ],
            'parent-parts' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->parentParts;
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
                    return $resource->validations;
                },
            ],
        ];
    }
}
