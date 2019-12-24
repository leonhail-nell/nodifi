<?php

namespace App\JsonApi\V1\Applications;

use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Neomerx\JsonApi\Contracts\Schema\SchemaFactoryInterface;
use Neomerx\JsonApi\Schema\SchemaProvider;

class Schema extends SchemaProvider
{

    /**
     * @var string
     */
    protected $resourceType = 'applications';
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
        $fields = Config::get('jsonapi-v1-schema.applications');

        return $this->schemaHelper->configFields($fields, $resource);
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'addresses' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'assets' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'boxes' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'businesses' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'loans' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'occupancies' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'people' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'purchases' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'references' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
        ];
    }
}
