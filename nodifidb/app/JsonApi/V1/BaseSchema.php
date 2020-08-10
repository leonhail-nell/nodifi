<?php

namespace App\JsonApi\V1;

use Neomerx\JsonApi\Schema\SchemaProvider;
use App\Http\Helpers\JsonApi\SchemaHelpers as Helper;

abstract class BaseSchema extends SchemaProvider
{
    protected $resourceType = '';

    /**
     * @param $resource
     *      the domain record being serialized.
     * @return string
     */
    public function getId($resource) {
        return (string) $resource->getRouteKey();
    }

    /**
     * @param $resource
     *      the domain record being serialized.
     * @return array
     */
    public function getAttributes($resource)
    {
        $fields = config("jsonapi-v1-schema.{$this->resourceType}");

        return Helper::configFields($fields, $resource);
    }

    // Auto Loaded included resources
    public function getIncludePaths() {
        return [];
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships) {
        return [];
    }
}
