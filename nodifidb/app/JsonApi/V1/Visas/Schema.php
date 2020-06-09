<?php

namespace App\JsonApi\V1\Visas;

use Carbon\Carbon;
use Neomerx\JsonApi\Schema\SchemaProvider;
use Illuminate\Support\Facades\Config;
use Neomerx\JsonApi\Contracts\Schema\SchemaFactoryInterface;

class Schema extends SchemaProvider
{

    /**
     * @var string
     */
    protected $resourceType = 'visas';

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
        $fields = Config::get('jsonapi-v1-schema.visas');
        return $this->schemaHelper->configFields($fields, $resource);
    }
}
