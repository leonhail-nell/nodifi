<?php

namespace App\JsonApi\V1\Validations;

use Neomerx\JsonApi\Schema\SchemaProvider;
use Illuminate\Support\Facades\Config;
use Neomerx\JsonApi\Contracts\Schema\SchemaFactoryInterface;

class Schema extends SchemaProvider
{

    /**
     * @var string
     */
    protected $resourceType = 'validations';

    /**
     * @var \App\Http\Helpers\JsonApi\Schema
     */
    protected $schemaHelper;

    public function __construct(SchemaFactoryInterface $factory)
    {
        parent::__construct($factory);
        $this->schemaHelper = new \App\Http\Helpers\JsonApi\Schema();
    }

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
        $fields = Config::get('jsonapi-v1-schema.validations');
        return $this->schemaHelper->configFields($fields, $resource);
    }

    /**
     * This resource has no self or related links as it is not
     * directly accessible.
     */
    public function getResourceLinks($resource)
    {
        return [];
    }
}
