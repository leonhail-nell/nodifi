<?php

namespace Tests\Feature\Api;

use Tests\TenancyTestCase;
use Illuminate\Support\Facades\URL;
use App\Http\Helpers\Console;

abstract class TestCase extends TenancyTestCase
{
    protected $namespace = 'api/v1';
    private $headers = [
        'Accept' => 'application/vnd.api+json',
        'Content-Type' => 'application/vnd.api+json'
    ];

    protected function getRequest(String $resource, String $parameters, String $namespace = null)
    {
        $namespace = is_null($namespace) ? $this->namespace : $namespace;
        $api = "$namespace/$resource?$parameters";

        Console::info("Resource: $resource");
        Console::info("URL: " . url()->current() . '/' . $api);

        $response = $this->getJson($api, $this->headers);

        // required to reset tenant domain else it will just append $api to previous url
        $this->refreshApplication();
        URL::forceRootUrl("http://{$this->tenantDomain}");
        // -------------------------------------------

        return $response;
    }
}
