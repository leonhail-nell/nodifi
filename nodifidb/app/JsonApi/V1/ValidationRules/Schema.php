<?php

namespace App\JsonApi\V1\ValidationRules;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'validation-rules';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        $metaData = [
            'excluded_related_message' => $this->getMessage('excluded-related')
        ];

        return $this->formatRelationships([
            'validations' => [
                self::META => function () use ($resource, $metaData) {
                    return [
	                    "message" => $metaData['excluded_related_message'],
                    ];
                },
            ],
            'field' => [
                self::DATA => function () use ($resource) {
                    return $resource->field;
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
