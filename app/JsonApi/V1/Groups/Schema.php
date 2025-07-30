<?php

namespace App\JsonApi\V1\Groups;

use App\JsonApi\V1\BaseSchema;
use Illuminate\Support\Arr;

class Schema extends BaseSchema
{
    protected $resourceType = 'groups';

    public function getAttributes($resource)
    {
        return Arr::except(parent::getAttributes($resource), [
            'original-tenant-id',
            'sms-from-name',
            'enterprise-id',
            'platform',
            'service-plan-code',
            'service-plan-name',
            'broker-type',
            'credit-license-source',
            'destination-group-id',
            'aggregator-upfront-split',
        ]);
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'active-theme' => [],
            'active-email-theme' => [],
            'organisation' => [],
            'users' => 'exclude',
            'applications' => 'exclude',
            'themes' => 'exclude',
            'parent' => [],
            'children' => [],
            'event-logs' => 'exclude',
        ]);
    }
}
