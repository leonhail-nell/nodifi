<?php

namespace App\JsonApi\V1\Expenses;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'expenses';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'application' => [
                self::DATA => function () use ($resource) {
                    return $resource->application;
                },
            ],
            'businesses' => [
                self::DATA => function () use ($resource) {
                    return $resource->businesses;
                },
            ],
            'people' => [
                self::DATA => function () use ($resource) {
                    return $resource->people;
                },
            ],
            'address' => [
                self::DATA => function () use ($resource) {
                    return $resource->address;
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
