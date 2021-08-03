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

    protected function formatRelationships($resource, $relationships)
    {
        $messages = $this->getMessages();

        foreach($relationships as $alias => &$data)
        {
            if ($data == 'exclude') {

                $data = [];

                $data[self::META] = function () use ($messages) {
                    return [
	                    "message" => $messages['relationship-data-excluded'],
                    ];
                };
                $data[self::SHOW_RELATED] = true;
                $data[self::SHOW_SELF] = true;
            }
            else if ($data == 'hide') {
                continue; // do not show anything in api
            }
            else {

                $config = config('json-api-v1.schema.relationships');

                // * Add links
                $data[self::SHOW_RELATED] = $data[self::SHOW_RELATED] ?? $config['show_related'];
                $data[self::SHOW_SELF]    = $data[self::SHOW_SELF]    ?? $config['show_self'];
                $data[self::DATA]         = $data[self::DATA]         ?? function () use ($resource, $alias, $data) {

                    $_relationship = $data['relationship'] ?? str_replace('-', '', lcfirst(ucwords($alias, '-')));

                    if ( !method_exists(get_class($resource), $_relationship) ) {
                        abort(500, "Relationship does not exist [$_relationship]. Check resource schema.");
                    }

                    return $resource->$_relationship;
                };
            }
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
