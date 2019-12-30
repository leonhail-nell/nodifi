<?php

namespace App\JsonApi\V1\People;

use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Neomerx\JsonApi\Contracts\Schema\SchemaFactoryInterface;
use Neomerx\JsonApi\Schema\SchemaProvider;

class Schema extends SchemaProvider
{

    /**
     * @var string
     */
    protected $resourceType = 'people';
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
        $fields = Config::get('jsonapi-v1-schema.people');

        return $this->schemaHelper->configFields($fields, $resource);
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'application' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'addresses' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'incomes' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'assets' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'liabilities' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'occupancies' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'references' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ]
        ];
    }
}
