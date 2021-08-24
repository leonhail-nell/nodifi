<?php

namespace App\JsonApi\V1;

use App\Http\Helpers\JsonApi\Filters\AuthFilter;
use App\Http\Helpers\JsonApi\Resources;
use Neomerx\JsonApi\Schema\SchemaProvider;
use App\Http\Helpers\JsonApi\SchemaHelpers as Helper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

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
        return Helper::configFields($this->resourceType, $resource);
    }

    // Auto Loaded included resources
    public function getIncludePaths() {
        return [];
    }

    public function getRelationships($resource, $isPrimary, array $includeRelationships) {
        return [];
    }

    protected function formatRelationships($resource, $relationships)
    {
        foreach($relationships as $alias => &$data)
        {
            if ($data == 'exclude') {

                $data = [];

                $data[self::META] = function () {
                    return [
	                    "data-excluded" => 1,
                    ];
                };
                $data[self::SHOW_RELATED] = $data[self::SHOW_RELATED] ?? true;
                $data[self::SHOW_SELF]    = $data[self::SHOW_SELF]    ?? true;
            }
            else if ($data == 'hide') {
                unset($relationships[$alias]);
            }
            else if ($data == 'filter-by-auth') {

                $data = [];

                $relationship = $this->getRelationship($resource, $alias, $data['relationship'] ?? null);

                $relatedResource = $resource->$relationship();
                $filteredRecords = (new AuthFilter($this->getRelatedResourceType($relatedResource), $resource->$relationship()))->run();

                $authFiltered = $relatedResource->count() !== 0 ? $filteredRecords->count() < $relatedResource->count() : false;

                $data[self::DATA] = $filteredRecords->get()->all();

                if ($authFiltered) {
                    $data[self::META] = function () {
                        return [
                            "data-filtered-by-auth" => "1",
                        ];
                    };
                }
            }
            else {

                $config = config('json-api-v1.schema.relationships');

                $defaultData = function () use ($resource, $alias, $data) {

                    $relationship = $this->getRelationship($resource, $alias, $data['relationship'] ?? null);

                    return $resource->$relationship;
                };

                // * Add links
                $data[self::SHOW_RELATED] = $data[self::SHOW_RELATED] ?? $config['show_related'];
                $data[self::SHOW_SELF]    = $data[self::SHOW_SELF]    ?? $config['show_self'];
                $data[self::DATA]         = $data[self::DATA]         ?? $defaultData;
            }
        }

        return $relationships;
    }

    public function getRelationship($resource, $alias, $relationship = null) {

        $relationship = $relationship ?? str_replace('-', '', lcfirst(ucwords($alias, '-')));

        if ( !method_exists(get_class($resource), $relationship) ) {
            abort(500, "Relationship does not exist [$relationship]. Check resource schema.");
        }

        return $relationship;
    }

    public function getRelatedResourceType($relatedResource) {

        $relatedClass = get_class($relatedResource->getRelated());

        $_getModelConfigByClass = function($model) use ($relatedClass) {
            return $model['class'] == $relatedClass;
        };

        $resource = array_keys(array_filter(config('models.tenants'), $_getModelConfigByClass));
        $resource = array_pop($resource);

        return $resource;
    }

    public function getResourceLinks($resource)
    {
        return config('json-api-v1.schema.resource.links') ? parent::getResourceLinks($resource) : null;
    }
}
