<?php

namespace App\JsonApi\V1\Organisations;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'organisations';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'themes' => 'exclude',
            'users'  => 'exclude',
            'user-setting' => array(),
        ]);
    }
}
