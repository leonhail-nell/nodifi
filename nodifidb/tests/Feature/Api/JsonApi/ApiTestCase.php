<?php

namespace Tests\Feature\Api\JsonApi;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Support\Facades\URL;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Helpers\Tests\FactoryHelpers;

// TODO Apply new ApiTestCase (the one in Tests\) to TestCase and JsonApi Tests
abstract class ApiTestCase extends TenancyTestCase
{
    public $bodyOut;
    protected $namespace = 'api/v1';
    private $headers = [
        'Accept' => 'application/vnd.api+json',
        'Content-Type' => 'application/vnd.api+json'
    ];

    public function setUp(): void
    {
        parent::setUp();

        URL::forceRootUrl("http://{$this->domain}");
    }

    /**
     * Maybe create a Request Class for these
     */

    protected function getRequest(String $resource, $id = null, String $parameters = null, String $namespace = '')
    {
        $api = $this->generateApiUrl($namespace, $resource, $id, $parameters);

        $response = $this->getJson($api, $this->headers);

        $this->logs('get', [$resource, $response, $parameters]);

        $this->refreshURL();

        return $response;
    }

    protected function postRequest(String $resource, String $parameters = null, String $namespace = '')
    {
        $api = $this->generateApiUrl($namespace, $resource, null, $parameters);
        $body = $this->generateRequestBody('post', $resource);

        $response = $this->postJson($api, $body, $this->headers);

        $this->logs('post', [$resource, $response, $parameters], $body);

        $this->refreshURL();

        return $response;
    }

    protected function patchRequest(String $resource, $id, String $parameters = null, String $namespace = '')
    {
        $api = $this->generateApiUrl($namespace, $resource, $id, $parameters);
        $body = $this->generateRequestBody('patch', $resource, $id);

        $response = $this->patchJson($api, $body, $this->headers);

        $this->logs('patch', [$resource, $response, $parameters], $body);

        $this->refreshURL();

        return $response;
    }

    protected function deleteRequest(String $resource, $id, String $namespace = '')
    {
        $api = $this->generateApiUrl($namespace, $resource, $id);

        $response = $this->deleteJson($api, [], $this->headers);

        $this->logs('delete', [$resource, $response, null]);

        $this->refreshURL();

        return $response;
    }

    protected function generateApiUrl(String $namespace, String $resource, String $id = null, String $parameters = null)
    {
        $namespace = ($namespace == '') ? $this->namespace : $namespace;
        $id = is_null($id) ? '' : "/$id";
        $parameters = is_null($parameters) ? '' : "?$parameters";

        return "$namespace/$resource" . $id . $parameters;
    }

    protected function logs($method, Array $data, $body = null)
    {
        list($resource, $response, $parameters) = $data;
        $parameters = is_null($parameters) ? '' : "?$parameters";

        Console::info("\nResource: $resource", false);
        Console::info('['.strtoupper($method).'] URL: ' . url()->current() . $parameters, false);

        if (in_array($method, ['post', 'patch'])) {
            Console::log("Body:", false);
            Console::dump(json_encode($body, JSON_PRETTY_PRINT), false);
        }

        $content = json_decode($response->content());

        if ($content && property_exists($content, 'message')) {
            Console::warning("Error in Request", false);
            Console::warning($content->message, false);
        }
    }

    /**
     * @param type http POST/PATCH
     * @param resource resource name in config('models.tenants)
     * @param id (optional) only needed for patch requests
     */
    protected function generateRequestBody(String $type, String $resource, String $id = null)
    {
        $body = array(
            'data' => [
                'type' => $resource
            ],
        );

        if ($attributes = $this->generateAttributes($resource)) {
            $body['data']['attributes'] = $attributes;
        }

        if ($relationships = $this->generateRelationships($resource)) {
            $body['data']['relationships'] = $relationships;
        }

        if ($type == 'patch') {
            $body['data']['id'] = (string) $id;
        }

        $this->bodyOut = $body;

        return $body;
    }

    /**
     * @param resource resource name in config('models.tenants)
     */
    protected function generateAttributes(String $resource)
    {
        //  Make a eloquent record from factory. This doesn't save it to database.
        $dummyRecord = factory(Resources::getClass($resource))->make();
        $relationships = array_keys(Resources::getRelated($resource));

        // Get attributes and values (array)
        $attributes = json_decode($dummyRecord, true);

        $formattedAttr = [];
        foreach($attributes as $field => $value)
        {
            if (str_contains($field, 'id') || in_array($field, $relationships)) continue;

            $field = str_replace('_', '-', $field);
            $formattedAttr[$field] = $value;
        }

        return $formattedAttr;
    }

    /**
     * @param resource resource name in config('models.tenants)
     */
    protected function generateRelationships(String $resource)
    {
        $relationships = config("test.api.relationships.$resource");

        if (is_null($relationships)) return null;

        $output = [];
        foreach($relationships as $relationship => $resourceType)
        {
            $resource = FactoryHelpers::getRandomRecords($resourceType);

            if (!$resource) {
                $resource = factory(Resources::getClass($resourceType))->create();
            }

            $output[$relationship]['data'] = [
              'type' => $resourceType,
              'id' =>  (string) $resource->id,
            ];
        }

        return $output;
    }


    // Needs to be called every after Request in a single test function.
    // Not doing this will result to each request appending to the previous request
    protected function refreshURL()
    {
        $this->refreshApplication();

        // required after refresh because it gets unloaded after application is refreshed
        tenancy()->initialize(tenancy()->findByDomain($this->domain));

        URL::forceRootUrl("http://{$this->domain}");
    }

    protected function headers() {
        return $this->headers;
    }
}