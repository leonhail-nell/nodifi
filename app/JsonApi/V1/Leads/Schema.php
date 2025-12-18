<?php

namespace App\JsonApi\V1\Leads;

use App\JsonApi\V1\BaseSchema;
use Illuminate\Support\Arr;

class Schema extends BaseSchema
{
    protected $resourceType = 'leads';

    public function getAttributes($resource)
    {
        return Arr::except(parent::getAttributes($resource), [
            'employer-name',
            'client-permission-given',
            'best-time-to-contact',
            'purpose',
            'source',
        ]);
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'application' => [],
        ]);
    }
}
