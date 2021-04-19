<?php

namespace App\JsonApi\V1\Loans;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'loans';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'application' => [
                self::DATA => function () use ($resource) {
                    return $resource->application;
                },
            ],
            // ! [FLEX1-569]
            // 'businesses' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->businesses;
            //     },
            // ],
            // 'people' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->people;
            //     },
            // ],
            // 'references' => [
            //     self::DATA => function () use ($resource) {
            //         return $resource->references;
            //     },
            // ],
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
