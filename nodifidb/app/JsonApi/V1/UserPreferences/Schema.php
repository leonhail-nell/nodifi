<?php

namespace App\JsonApi\V1\UserPreferences;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'user-preferences';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'user'         => array(),
            'active-group' => array(),
        ]);
    }
}
