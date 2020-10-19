<?php

namespace Tests\Feature\Api;

use Tests\ApiTestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;
use App\Http\Helpers\Tests\FactoryHelpers;
use App\Traits\TestLogging;

class NullFieldsTest extends ApiTestCase
{
    use TestLogging;

    // See other Variables in Parent Class

	/**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = null;
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = [];

    // This runs every for testFunction
    public function setUp(): void {
        parent::setUp();
    }

    // Add any one time initializations here
    protected function init() {}

    public function testStart() {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testScenario()
    {
        $resources = ['addresses', 'assets', 'businesses', 'expenses', 'incomes', 'liabilities', 'people', 'purchases', 'references'];
        $this->description("Running POST/PATCH Requests with null fields in attributes. No relationships.");

        foreach($resources as $resource)
        {
            $this->requestAndAssert($resource, 'post');

            $this->requestAndAssert($resource, 'patch');
        }
    }

    // ************************************************************

    public function testEnd() {
        $this->end();
    }

    private function requestAndAssert($resource, $httpMethod)
    {
        $this->scenario("[$httpMethod] $resource");

        switch ($httpMethod) {
            case 'post':
                $response = $this->postRequest($resource);
            break;
            case 'patch':
                $record = FactoryHelpers::makeResource($resource);
                $response = $this->patchRequest($resource, $record->id);
            break;

            default:
                Console::alert("http method: $httpMethod not supported."); die();
                break;
        }

        $content = json_decode($response->content());

        $assertion = !isset($content->exception);
        $expect = 'Successful request.';
        $actual = $assertion ? $expect : 'Unsuccessful. Has exception.';

        $this->result($assertion);
        $this->expected($expect);
        $this->actual($actual);

        $this->debug([
            'endpoint'      => $this->endpoint(),
            'request_body'  => $this->body,
            'content'       => CommonHelpers::limitStrLen(json_encode($content, JSON_PRETTY_PRINT)),
            'exception'     => $content->exception ?? 'none',
            'error_message' => $content->message ?? 'none',
        ]);

        $this->log();

        $this->assertTrue($assertion);
    }

    protected function modifyRequestBody(&$body)
    {
        foreach($body['data']['attributes'] as $field => $value) {
            $body['data']['attributes'][$field] = null;
        }

        unset($body['data']['relationships']);
    }
}