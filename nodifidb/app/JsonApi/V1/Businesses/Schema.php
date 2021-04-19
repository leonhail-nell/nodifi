<?php

namespace App\JsonApi\V1\Businesses;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'businesses';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'addresses' => [
                self::DATA => function () use ($resource) {
                    return $resource->addresses;
                },
            ],
            'application' => [
                self::DATA => function () use ($resource) {
                    return $resource->application;
                },
            ],
            'assets' => [
                self::DATA => function () use ($resource) {
                    return $resource->assets;
                },
            ],
            'expenses' => [
                self::DATA => function () use ($resource) {
                    return $resource->expenses;
                },
            ],
            'incomes' => [
                self::DATA => function () use ($resource) {
                    return $resource->incomes;
                },
            ],
            'liabilities' => [
                self::DATA => function () use ($resource) {
                    return $resource->liabilities;
                },
            ],
            // ! [FLEX1-569]
            // 'people' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->people;
            //     },
            // ],
            // 'businesses' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->businesses;
            //     },
            // ],
            // 'parent-businesses' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->parentBusinesses;
            //     },
            // ],
            // 'parent-loans' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->parentLoans;
            //     },
            // ],
            'parent-parts' => [
                self::DATA => function () use ($resource) {
                    return $resource->parentParts;
                },
            ],
            'child-parts' => [
                self::DATA => function () use ($resource) {
                    return $resource->childParts;
                },
            ],
            'kind' => [
                self::DATA => function () use ($resource) {
                    return $resource->kind;
                },
            ],
            'validations' => [
                self::DATA => function () use ($resource) {
                    return $resource->validations()->get();
                },
            ],
        ]);
    }
}
