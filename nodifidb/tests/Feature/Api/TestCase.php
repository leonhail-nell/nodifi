<?php

namespace Tests\Feature\Api;

use Tests\ResourcesTestCase;
use Illuminate\Support\Facades\URL;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;

abstract class TestCase extends ResourcesTestCase
{
    protected $namespace = 'api/v1';
    private $headers = [
        'Accept' => 'application/vnd.api+json',
        'Content-Type' => 'application/vnd.api+json'
    ];
    protected $useActingAs = false;
    private $actingAs;

    public function setUp(): void
    {
        parent::setUp();

        $this->actingAs = \App\User::first();

        URL::forceRootUrl("http://{$this->tenantDomain}");
    }

    /**
     * Maybe create a Request Class for these
     */

    protected function getRequest(String $resource, $id = null, String $parameters = null, String $namespace = '')
    {
        $api = $this->generateApiUrl($namespace, $resource, $id, $parameters);

        if ($this->useActingAs) {
            $response = $this->actingAs($this->actingAs)->getJson($api, $this->headers);
        } else {
            $response = $this->getJson($api, $this->headers);
        }

        $response = $this->getJson($api, $this->headers);

        $this->logs('get', [$resource, $response, $parameters]);

        $this->refreshURL();

        return $response;
    }

    protected function postRequest(String $resource, String $parameters = null, String $namespace = '')
    {
        $api = $this->generateApiUrl($namespace, $resource, null, $parameters);
        $body = $this->generateRequestBody('post', $resource);

        if ($this->useActingAs) {
            $response = $this->actingAs($this->actingAs)->postJson($api, $body, $this->headers);
        } else {
            $response = $this->postJson($api, $body, $this->headers);
        }

        $this->logs('post', [$resource, $response, $parameters], $body);

        $this->refreshURL();

        return $response;
    }

    protected function patchRequest(String $resource, Int $id, String $parameters = null, String $namespace = '')
    {
        $api = $this->generateApiUrl($namespace, $resource, $id, $parameters);
        $body = $this->generateRequestBody('patch', $resource, $id);

        if ($this->useActingAs) {
            $response = $this->actingAs($this->actingAs)->patchJson($api, $body, $this->headers);
        } else {
            $response = $this->patchJson($api, $body, $this->headers);
        }

        $this->logs('patch', [$resource, $response, $parameters], $body);

        $this->refreshURL();

        return $response;
    }

    protected function deleteRequest(String $resource, Int $id, String $namespace = '')
    {
        $api = $this->generateApiUrl($namespace, $resource, $id);

        if ($this->useActingAs) {
            $response = $this->actingAs($this->actingAs)->deleteJson($api, [], $this->headers);
        } else {
            $response = $this->deleteJson($api, [], $this->headers);
        }

        $this->logs('delete', [$resource, $response, null]);

        $this->refreshURL();

        return $response;
    }

    private function generateApiUrl(String $namespace, String $resource, String $id = null, String $parameters = null)
    {
        $namespace = ($namespace == '') ? $this->namespace : $namespace;
        $id = is_null($id) ? '' : "/$id";
        $parameters = is_null($parameters) ? '' : "?$parameters";

        return "$namespace/$resource" . $id . $parameters;
    }

    private function logs($method, Array $data, $body = null)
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
            Console::alert($content->message, false);
        }
    }

    /**
     * @param type http POST/PATCH
     * @param resource resource name in config('models.tenants)
     * @param id (optional) only needed for patch requests
     */
    private function generateRequestBody(String $type, String $resource, Int $id = null)
    {
        $body = array(
            'data' => [
                'type' => $resource,
                'attributes' => $this->generateAttributes($resource),
            ],
        );

        if ($relationships = $this->generateRelationships($resource)) {
            $body['data']['relationships'] = $relationships;
        }

        if ($type == 'patch') {
            $body['data']['id'] = (string) $id;
        }

        return $body;
    }

    /**
     * @param resource resource name in config('models.tenants)
     */
    private function generateAttributes(String $resource)
    {
        //  Make a eloquent record from factory. This doesn't save it to database.
        $dummyRecord = factory(Resources::getClass($resource))->make();
        // Get attributes and values (array)
        $attributes = json_decode($dummyRecord, true);

        return $attributes;
    }

    /**
     * @param resource resource name in config('models.tenants)
     */
    private function generateRelationships(String $resource)
    {
        $relationships = config("tests.required.relationships.$resource");

        if (is_null($relationships)) return null;

        $output = [];
        foreach($relationships as $relationship => $resourceType)
        {
            $resource = factory(Resources::getClass($resourceType))->create();

            $output[$relationship]['data'] = [
              'type' => $resourceType,
              'id' =>  (string) $resource->id,
            ];
        }

        return $output;
    }


    // Needs to be called every after Request in a single test function.
    // Not doing this will result to each request appending to the previous request
    private function refreshURL()
    {
        $this->refreshApplication();

        // required after refresh because it gets unloaded after application is refreshed
        tenancy()->initialize(tenancy()->findByDomain($this->tenantDomain));

        URL::forceRootUrl("http://{$this->tenantDomain}");
    }
}
