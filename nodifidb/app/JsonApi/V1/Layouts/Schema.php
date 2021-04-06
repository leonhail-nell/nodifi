<?php

namespace App\JsonApi\V1\Layouts;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'layouts';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships([
            'steps' => [
                self::DATA => function () use ($resource) {
                    return $resource->steps;
                },
            ],
            'spaces' => [
                self::DATA => function () use ($resource) {
                    return $resource->spaces;
                },
            ],
        ]);
    }
}
