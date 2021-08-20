<?php

namespace App\JsonApi\V1\Users;

use App\JsonApi\V1\BaseSchema;

class Schema extends BaseSchema
{
    protected $resourceType = 'users';

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return $this->formatRelationships($resource, [
            'user-setting'         => array(),
            'roles'                => array(),
            'organisation'         => array(),
            'groups'               => array(),
            'quote-settings'       => 'exclude',
            'created-applications' => 'exclude',
            /*
            [
                self::DATA => function () use ($resource) {
                    return Resources::filterToLevel('applications', $resource->createdApplications())->get();
                },
            ]
             */
            'applications'         => 'exclude',
            /*
            [
                self::DATA => function () use ($resource) {
                    return Resources::filterToLevel('applications', $resource->applications())->get();
                },
            ]
             */
        ]);
    }
}
