<?php

namespace App\JsonApi\V1\Validations;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'validations';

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
            'validation-rule' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->validationRule;
                },
            ],
            'field' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->field;
                },
            ],
            'validatable' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->validatable ? $resource->validatable()->get() : null;
                },
            ],
        ];
    }
}
