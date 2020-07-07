<?php

namespace App\JsonApi\V1\StepStatuses;

use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Neomerx\JsonApi\Contracts\Schema\SchemaFactoryInterface;
use Neomerx\JsonApi\Schema\SchemaProvider;

class Schema extends SchemaProvider
{

    /**
     * @var string
     */
    protected $resourceType = 'step-statuses';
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
        $fields = Config::get("jsonapi-v1-schema.flex.{$this->resourceType}");

        return $this->schemaHelper->configFields($fields, $resource);
    }

    public function getIncludePaths()
    {
        return [
            // 'steps',
        ];
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'flow-status' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->flowStatus;
                },
            ],
            'step' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->step;
                },
            ],
            'flow' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->flow;
                },
            ],
            'application' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
                self::DATA => function () use ($resource) {
                    return $resource->application;
                },
            ],
        ];
    }
}
