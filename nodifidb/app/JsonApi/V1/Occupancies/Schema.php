<?php

namespace App\JsonApi\V1\Occupancies;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'occupancies';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'application' => [
                self::DATA => function () use ($resource) {
                    return $resource->application;
                },
            ],
            'address' => [
                self::DATA => function () use ($resource) {
                    return $resource->address;
                },
            ],
            'person' => [
                self::DATA => function () use ($resource) {
                    return $resource->person;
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
