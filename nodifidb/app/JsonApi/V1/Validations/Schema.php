<?php

namespace App\JsonApi\V1\Validations;

use App\JsonApi\V1\BaseSchema;
use App\Models\Application\Validation;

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
                    // NOTE: This will depend to Laravel instead of JSON API Package because in the package, if its morphTo relationship, the data will be placed to $resource attribute with "able" suffix.
                    return (Validation::find($resource->id)->validatable) ? $resource->validatable()->get() : null;
                },
            ],
        ];
    }
}
