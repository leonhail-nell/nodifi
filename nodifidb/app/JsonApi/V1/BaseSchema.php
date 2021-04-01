<?php

namespace App\JsonApi\V1;

use Neomerx\JsonApi\Schema\SchemaProvider;
use App\Http\Helpers\JsonApi\SchemaHelpers as Helper;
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

    protected function formatRelationships($relationships)
    {
        foreach($relationships as &$data)
        {
            $relationshipsConfig = config('json-api-v1.schema.relationships');

            // * Add links
            $data[self::SHOW_SELF] = $data[self::SHOW_SELF] ?? $relationshipsConfig['show_self'];
            $data[self::SHOW_RELATED] = $data[self::SHOW_RELATED] ?? $relationshipsConfig['show_related'];
        }

        return $relationships;
    }

    public function getResourceLinks($resource)
    {
        return config('json-api-v1.schema.resource.links') ? parent::getResourceLinks($resource) : null;
    }

    protected function getMessage($type)
    {
        $message = config("api.messages.$type");

        // additional messages formats
        switch ($type)
        {
            case 'excluded-related':
                $docsPath = config('api.docs.path');
                $message .= URL::to("$docsPath/relationships#reference-data-operational-data");
            break;

            default: break;
        }

        return $message;
    }
}
