<?php

namespace App\JsonApi\V1\Users;

use Carbon\Carbon;
use Neomerx\JsonApi\Schema\SchemaProvider;

class Schema extends SchemaProvider
{

    /**
     * @var string
     */
    protected $resourceType = 'users';

    /**
     * @param $resource
     *      the domain record being serialized.
     * @return string
     */
    public function getId($resource)
    {
        return (string) $resource->getRouteKey();
    }

    /**
     * @param $resource
     *      the domain record being serialized.
     * @return array
     */
    public function getAttributes($resource)
    {
        return [
            'username' => $resource->username,
            'created_at' => $resource->created_at ? Carbon::parse($resource->created_at)->format('Y-m-d H:i:s') : null,
            'updated_at' => $resource->updated_at ? Carbon::parse($resource->updated_at)->format('Y-m-d H:i:s') : null
        ];
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'applications' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
        ];
    }
}
