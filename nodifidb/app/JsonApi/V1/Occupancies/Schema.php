<?php

namespace App\JsonApi\V1\Occupancies;

use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Neomerx\JsonApi\Contracts\Schema\SchemaFactoryInterface;
use Neomerx\JsonApi\Schema\SchemaProvider;

class Schema extends SchemaProvider
{

    /**
     * @var string
     */
    protected $resourceType = 'occupancies';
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
        $fields = Config::get('jsonapi-v1-schema.occupancies');

        return $this->schemaHelper->configFields($fields, $resource);
    }

    public function getIncludePaths()
    {
        return [
            // 'application',
            // 'address',
            // 'person',
        ];
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'application' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->application;
                },
            ],
            'address' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->address;
                },
            ],
            'person' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->person;
                },
            ]
        ];
    }
}
