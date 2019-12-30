<?php

namespace App\JsonApi\V1\Expenses;

use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Neomerx\JsonApi\Contracts\Schema\SchemaFactoryInterface;
use Neomerx\JsonApi\Schema\SchemaProvider;

class Schema extends SchemaProvider
{

    /**
     * @var string
     */
    protected $resourceType = 'expenses';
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
        $fields = Config::get('jsonapi-v1-schema.expenses');

        return $this->schemaHelper->configFields($fields, $resource);
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [
            'application' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'businesses' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'people' => [
                self::SHOW_SELF => true,
                self::SHOW_RELATED => true,
            ],
            'address' => [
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
        ];
    }
}
