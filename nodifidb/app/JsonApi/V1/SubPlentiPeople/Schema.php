<?php

namespace App\JsonApi\V1\SubPlentiPeople;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'sub-plenti-people';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application'  => array(),
            'person'       => array(),
            'validations' => 'exclude',
        ]);
    }
}
