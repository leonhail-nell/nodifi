<?php

namespace App\JsonApi\V1\FlowStatuses;

use App\JsonApi\V1\BaseSchema;
use App\Models\Flex\FlowStatus;

class Schema extends BaseSchema
{
    protected $resourceType = 'flow-statuses';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application'   => [],
            'flow'          => [],
            'step-statuses' => [],
            'entity' => [
                self::DATA => function () use ($resource) {
                    // NOTE: This will depend on Laravel instead of the JSON API Package because in the package, if its morphTo relationship, the data will be placed in the $resource attribute with "able" suffix.
                    return (FlowStatus::find($resource->id)->entity) ? $resource->entity()->first() : null;
                },
            ],
        ]);
    }
}
