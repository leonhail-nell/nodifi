<?php

namespace App\JsonApi\V1\Assets;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'assets';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'address' => [
                self::DATA => function () use ($resource) {
                    return $resource->address;
                },
            ],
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
            'people' => [
                self::DATA => function () use ($resource) {
                    return $resource->people;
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
