<?php

namespace Tests;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

abstract class ApiTestCase extends TenancyTestCase
{
    protected $namespace = 'api/v1';
    private $headers = [
        'Accept' => 'application/vnd.api+json',
        'Content-Type' => 'application/vnd.api+json',
    ];
    protected $useActingAs = false;

    protected $api = '';
    protected $method = '';
    protected $body = [];

    public function setUp(): void
    {
        parent::setUp();

        URL::forceRootUrl("http://{$this->domain}");
    }

    // --------------------------------------------------------
    // REQUEST FUNCTIONS
    // --------------------------------------------------------
    protected function getRequest(String $resource, $id = null, String $parameters = null, String $namespace = '')
    {
        return $this->request('get', [$resource, $id, $parameters, $namespace]);
    }

    protected function postRequest(String $resource, String $parameters = null, String $namespace = '')
    {
        $id = null;

        return $this->request('post', [$resource, $id, $parameters, $namespace]);
    }

    protected function patchRequest(String $resource, $id, String $parameters = null, String $namespace = '')
    {
        return $this->request('patch', [$resource, $id, $parameters, $namespace]);
    }

    protected function deleteRequest(String $resource, $id, String $namespace = '')
    {
        $parameters = null;

        return $this->request('delete', [$resource, $id, $parameters, $namespace]);
    }

    protected function request($method, $data): \Illuminate\Foundation\Testing\TestResponse
    {
        $this->method = $method;
        [$resource, $id, $parameters, $namespace] = $data;

        $this->api = $this->generateApiUrl($namespace, $resource, $id, $parameters);
        $this->body = $this->generateRequestBody($method, $resource, $id);

        // getJson, postJson, patchJson, deleteJson
        if ($method == 'get') {
            $response = $this->getJson($this->api, $this->headers);
        } else {
            $response = $this->{$method.'Json'}($this->api, $this->body, $this->headers);
        }

        $this->refreshURL();

        return $response;
    }

    // --------------------------------------------------------
    // REQUEST HELPERS
    // --------------------------------------------------------

    protected function generateApiUrl(String $namespace, String $resource, String $id = null, String $parameters = null): String
    {
        $namespace = $this->namespace ?: $namespace;
        $id = $id ? "/$id" : '';
        $parameters = $parameters ? "?$parameters" : '';

        $paths = $this->getOtherPaths();

        return "$namespace/$resource".$id.$paths.$parameters;
    }

    // Note: Override this function if you want to append additional path to api
    protected function getOtherPaths(): string
    {
        return '';
    }

    protected function endpoint()
    {
        return "[$this->method] ".url()->current().$this->api;
    }

    /**
     * @param type http POST/PATCH
     * @param resource resource name in config('models.tenants)
     * @param id (optional) only needed for patch requests
     *
     * @return array
     */
    protected function generateRequestBody(String $type, String $resource, String $id = null): array
    {
        switch ($type) {
            case 'post':
            case 'patch':
                $body = [
                    'data' => [
                        'type' => $resource,
                    ],
                ];

                if ($attributes = $this->generateAttributes($resource)) {
                    $body['data']['attributes'] = $attributes;
                }

                if ($relationships = $this->generateRelationships($resource)) {
                    $body['data']['relationships'] = $relationships;
                }

                if ($type == 'patch') {
                    $body['data']['id'] = (string) $id;
                }
            break;
            default:
                $body = [];
            break;
        }

        $this->modifyRequestBody($body);

        return $body;
    }

    // Note: Override this function if you want to modify request body before calling the request
    protected function modifyRequestBody(&$body)
    {
    }

    /**
     * @param resource resource name in config('models.tenants)
     *
     * @return array
     */
    protected function generateAttributes(String $resource): array
    {
        //  Make a eloquent record from factory. This doesn't save it to database.
        $dummyRecord = factory(Resources::getClass($resource))->make();
        $relationships = array_keys(Resources::getRelated($resource));

        // Get attributes and values (array)
        $attributes = json_decode($dummyRecord, true);

        $formattedAttr = [];
        foreach ($attributes as $field => $value) {
            if (str_contains($field, '_id') || in_array($field, $relationships)) {
                continue;
            }

            $field = str_replace('_', '-', $field);
            $formattedAttr[$field] = $value;
        }

        return $formattedAttr;
    }

    /**
     * @param resource resource name in config('models.tenants)
     *
     * @return
     */
    protected function generateRelationships(String $resource, $relationships = null): array
    {
        $relationships = $relationships ?? config("test.api.relationships.$resource");

        if (is_null($relationships)) {
            return [];
        }

        $output = [];
        foreach ($relationships as $relationship => $resourceType) {
            $isManyRelationship = Str::plural($relationship) == $relationship;
            $count = $isManyRelationship ? 2 : 1;

            $relatedResource = Resources::getResourceFromRelationship($resource, $relationship);
            $relatedRecords = FactoryHelpers::getRandomRecords($relatedResource, $count);
            $relatedRecords = $relatedRecords ?: FactoryHelpers::makeResource($relatedResource, [], $count);

            if ($isManyRelationship) {
                foreach ($relatedRecords as $record) {
                    $output[$relationship]['data'][] = [
                        'type' => $relatedResource,
                        'id' =>  (string) $record->id,
                    ];
                }
            } else {
                $output[$relationship]['data'] = [
                    'type' => $relatedResource,
                    'id' =>  (string) $relatedRecords->id,
                ];
            }
        }

        return $output;
    }

    // Needs to be called every after Request in a single test function.
    // Not doing this will result to each request appending to the previous request
    protected function refreshURL(): void
    {
        $this->refreshApplication();

        // required after refresh because it gets unloaded after application is refreshed
        tenancy()->initialize(tenancy()->findByDomain($this->domain));

        URL::forceRootUrl("http://{$this->domain}");
    }

    protected function headers(): array
    {
        return $this->headers;
    }
}
