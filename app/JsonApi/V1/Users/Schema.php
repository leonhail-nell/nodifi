<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'users';

    public function getAttributes($resource)
    {
        return array_merge(parent::getAttributes($resource), [
            'is-two-factor-enabled' => $resource->isTwoFactorEnabled(),
            'is-two-factor-confirmed' => $resource->isTwoFactorConfirmed(),
        ]);
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'user-setting' => [],
            'roles' => [],
            'groups' => [],
            'quote-settings' => 'exclude',
            'owned-applications' => 'exclude',
            'applications' => 'exclude',
            'committed-commitments' => 'exclude',
            'committer-commitments' => 'exclude',
            // 'preference'           => array(),
            'event-logs' => 'exclude',
        ]);
    }
}
