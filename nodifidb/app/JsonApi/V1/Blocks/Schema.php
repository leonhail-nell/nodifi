<?php

namespace App\JsonApi\V1\Blocks;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'blocks';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'settings'      => array(),
            'step'          => array(),
            'component'     => array(),
            'space'         => array(),
            'subscriptions' => array(),
        ]);
    }
}
