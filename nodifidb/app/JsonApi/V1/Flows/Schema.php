<?php

namespace App\JsonApi\V1\Flows;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'flows';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'steps' => [
                self::DATA => function () use ($resource) {
                    return $resource->steps;
                },
            ],
            'statuses' => [
                self::DATA => function () use ($resource) {
                    return $resource->statuses;
                },
            ],
            'step-statuses' => [
                self::DATA => function () use ($resource) {
                    return $resource->stepStatuses;
                },
            ],
            'validation-rules' => [
                self::DATA => function () use ($resource) {
                    return $resource->validationRules;
                },
            ],
            'fields' => [
                self::DATA => function () use ($resource) {
                    return $resource->fields;
                },
            ],
        ]);
    }
}
