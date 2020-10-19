<?php

namespace App\JsonApi\V1\ValidationRules;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'validation-rules';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'validations' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->validations()->get();
                },
            ],
            'field' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->field;
                },
            ],
            'flows' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->flows;
                },
            ],
        ];
    }
}
