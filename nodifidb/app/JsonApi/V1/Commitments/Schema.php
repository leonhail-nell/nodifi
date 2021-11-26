<?php

namespace App\JsonApi\V1\Commitments;

use App\JsonApi\V1\BaseSchema;
use App\Models\Application\Commitment;
use App\User;

class Schema extends BaseSchema
{
    protected $resourceType = 'commitments';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
 
        return $this->formatRelationships($resource, [
            'application' => array(),
            'terms'       => array(),
            'committer'   => array(),
            'committeds'   => [
                self::DATA => function () use ($resource) {
                    return (Commitment::find($resource->id)->committeds) ? $resource->committeds()->get() : null;
                },
            ],
        ]);
    }
}
