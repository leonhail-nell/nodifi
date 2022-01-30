<?php

namespace App\JsonApi\V1;

use App\Http\Helpers\JsonApi\Filters\RelationshipAuthFilter;
use App\Http\Helpers\JsonApi\SchemaHelpers as Helper;
use Neomerx\JsonApi\Schema\SchemaProvider;

abstract class BaseSchema extends SchemaProvider
{
    protected $resourceType = '';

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
        return Helper::configFields($this->resourceType, $resource);
    }

    // Auto Loaded included resources
    public function getIncludePaths()
    {
        return [];
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships)
    {
        return [];
    }

    protected function formatRelationships($resource, $relationships)
    {
        foreach ($relationships as $alias => &$data) {
            if ($data == 'exclude') {
                $data = [];

                $data[self::META] = function () {
                    return [
                        'data-excluded' => 1,
                    ];
                };
                $data[self::SHOW_RELATED] = $data[self::SHOW_RELATED] ?? true;
                $data[self::SHOW_SELF] = $data[self::SHOW_SELF] ?? true;
            } elseif ($data == 'hide') {
                unset($relationships[$alias]);
            } else {
                $config = config('json-api-v1.schema.relationships');

                // * Add links
                $data[self::SHOW_RELATED] = $data[self::SHOW_RELATED] ?? $config['show_related'];
                $data[self::SHOW_SELF] = $data[self::SHOW_SELF] ?? $config['show_self'];

                if ($data[self::DATA] ?? false) {
                    continue;
                }

                $relationship = $this->getRelationship($resource, $alias, $data['relationship'] ?? null);

                // $data[self::DATA] = function () use ($resource, $relationship) {
                //     return $resource->$relationship;
                // };

                $filter = new RelationshipAuthFilter($resource, $relationship);
                $filter->run();

                $data[self::DATA] = function () use ($filter) {
                    return $filter->getRecords();
                };

                if ($filter->isFiltered()) {
                    $data[self::META] = function () {
                        return [
                            'data-filtered-by-auth' => 1,
                        ];
                    };
                }
            }
        }

        return $relationships;
    }

    public function getResourceLinks($resource)
    {
        return config('json-api-v1.schema.resource.links') ? parent::getResourceLinks($resource) : null;
    }

    private function getRelationship($resource, $alias, $relationship)
    {
        $relationship = $relationship ?? str_replace('-', '', lcfirst(ucwords($alias, '-')));

        if (! method_exists(get_class($resource), $relationship)) {
            abort(500, "Relationship does not exist [$relationship]. Check resource schema.");
        }

        return $relationship;
    }
}
