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
            $data[self::SHOW_RELATED] = $data[self::SHOW_RELATED] ?? $relationshipsConfig['show_related'];
            $data[self::SHOW_SELF] = $data[self::SHOW_SELF] ?? $relationshipsConfig['show_self'];
        }

        return $relationships;
    }

    public function getResourceLinks($resource)
    {
        return config('json-api-v1.schema.resource.links') ? parent::getResourceLinks($resource) : null;
    }

    protected function getMessages()
    {
        $messages = config('api.messages');

        foreach($messages as $name => $message) {

            // additional messages formats
            switch ($name)
            {
                case 'relationship-data-excluded':
                    $docsPath = URL::to(config('api.docs.path'));
                    $message = str_replace('{docs_path}', $docsPath, $message);
                break;

                default: break;
            }

            $messages[$name] = $message;
        }

        return $messages;
    }
}
