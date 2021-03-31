<?php

namespace App\JsonApi\V1\Fields;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'fields';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'validations' => [
                self::DATA => function () use ($resource) {
                    return $resource->validations()->get();
                },
            ],
            'validation-rules' => [
                self::DATA => function () use ($resource) {
                    return $resource->validationRules;
                },
            ],
            'flows' => [
                self::DATA => function () use ($resource) {
                    return $resource->flows;
                },
            ],
        ]);
    }
}
