<?php

namespace Tests\Feature\Api;

use Tests\ResourcesTestCase;
use Illuminate\Support\Facades\URL;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;

abstract class TestCase extends ResourcesTestCase
{
    protected $namespace = 'api/v1';
    private $headers = [
        'Accept' => 'application/vnd.api+json',
        'Content-Type' => 'application/vnd.api+json'
    ];


    public function setUp(): void
    {
        parent::setUp();

        URL::forceRootUrl("http://{$this->tenantDomain}");
    }

    /**
     * Maybe create a Request Class for these
     */

    protected function getRequest(String $resource, $id = null, String $parameters = null, String $namespace = '')
    {
        $api = $this->generateApiUrl($namespace, $resource, $id, $parameters);

        $this->logs([$resource, 'get', $api]);

        $response = $this->getJson($api, $this->headers);

        $this->refreshURL();

        return $response;
    }

    protected function postRequest(String $resource, String $parameters = null, String $namespace = '')
    {
        $api = $this->generateApiUrl($namespace, $resource, null, $parameters);
        $body = $this->generateRequestBody('post', $resource);

        $this->logs([$resource, 'post', $api], $body);

        $response = $this->postJson($api, $body, $this->headers);

        $this->refreshURL();

        return $response;
    }

    protected function patchRequest(String $resource, Int $id, String $parameters = null, String $namespace = '')
    {
        $api = $this->generateApiUrl($namespace, $resource, $id, $parameters);
        $body = $this->generateRequestBody('patch', $resource, $id);

        $this->logs([$resource, 'patch', $api], $body);

        $response = $this->patchJson($api, $body, $this->headers);

        $this->refreshURL();

        return $response;
    }

    protected function deleteRequest(String $resource, Int $id, String $namespace = '')
    {
        $api = $this->generateApiUrl($namespace, $resource, $id);

        $this->logs([$resource, 'delete', $api]);

        $response = $this->deleteJson($api, [], $this->headers);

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

    private function logs(Array $data, $body = null)
    {
        list($resource, $type, $api) = $data;

        Console::info("\nResource: $resource");
        Console::info('['.strtoupper($type).'] URL: ' . url()->current() . '/' . $api);

        if (in_array($type, ['post', 'patch'])) {
            Console::log("Body:");
            dump($body);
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

        if ($type == 'patch') {
            $body['data']['id'] = (string) $id;
        }

        return $body;
    }

    /**
     * @param resource resource name in config('models.tenants)
     */
    private function generateAttributes(String $resource) {
        //  Make a eloquent record from factory. This doesn't save it to database.
        $dummyRecord = factory(Resources::getClass($resource))->make();
        // Get attributes and values (array)
        $attributes = json_decode($dummyRecord, true);

        return $attributes;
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
