<?php

namespace App\JsonApi\V1\People;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'people';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'application' => [
                self::DATA => function () use ($resource) {
                    return $resource->application;
                },
            ],
            'incomes' => [
                self::DATA => function () use ($resource) {
                    return $resource->incomes;
                },
            ],
            'assets' => [
                self::DATA => function () use ($resource) {
                    return $resource->assets;
                },
            ],
            'liabilities' => [
                self::DATA => function () use ($resource) {
                    return $resource->liabilities;
                },
            ],
            'expenses' => [
                self::DATA => function () use ($resource) {
                    return $resource->expenses;
                },
            ],
            'occupancies' => [
                self::DATA => function () use ($resource) {
                    return $resource->occupancies;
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
                self::DATA => function () use ($resource) {
                    return $resource->parentParts;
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
