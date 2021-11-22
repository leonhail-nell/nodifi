<?php

namespace App\JsonApi\V1\AuxPlentiPeople;

use App\JsonApi\V1\BaseSchema;
use App\Models\Application\AuxPlentiPerson;

class Schema extends BaseSchema
{
    protected $resourceType = 'aux-plenti-people';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => array(),
            'person'      => array(),
            'validations' => 'exclude',
        ]);
    }
}
