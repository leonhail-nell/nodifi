<?php

/**
 * * THIS WAS ONLY USED TO GENERATED API REQUEST AND RESPONSE PAYLOAD (POST/PATCH) FOR THE API DOCS
 * * Maybe modified to an actual test in the future.
 */

namespace Tests\Feature\Api;

use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use App\Traits\TestLogging;
use Illuminate\Support\Str;
use Tests\ApiTestCase;

class CRUDTest extends ApiTestCase
{
    use TestLogging;

    // See other Variables in Parent Class

    /**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database.
     */
    protected $databaseSetting = null;
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = [];

    private $resource;
    private $relationships = null;

    // This runs every for testFunction
    public function setUp(): void
    {
        parent::setUp();
    }

    // Add any one time initializations here
    protected function init()
    {
    }

    public function testStart()
    {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testScenario()
    {
        $resources = ['expenses']; // * Change this to the FAM resource
        $this->description('Generates request body and response body');

        foreach ($resources as $resource) {
            $this->resource = $resource;
            // ! DO NOT CHANGE ORDER
            $this->requestAndAssert('post');
            $this->requestAndAssert('patch');
            // $this->requestAndAssert('get');
            // $this->requestAndAssert('get-all');
            // $this->requestAndAssert('delete');

            $this->relationships = null;
        }
    }

    // ************************************************************

    public function testEnd()
    {
        $this->end();
    }

    private function requestAndAssert($httpMethod)
    {
        $this->httpMethod = $httpMethod;

        $this->scenario("[$httpMethod] $this->resource");

        switch ($httpMethod) {
            case 'post':
                $response = $this->postRequest($this->resource);
                $content = json_decode($response->content());
                $this->id = isset($content->data) ? $content->data->id : null;
            break;
            case 'patch':
                $response = $this->patchRequest($this->resource, $this->id);
            break;
            case 'get':
                $record = FactoryHelpers::makeResource($this->resource);
                $response = $this->getRequest($this->resource, $record->id);
            break;
            case 'get-all':
                $response = $this->getRequest($this->resource);
            break;
            case 'delete':
                $response = $this->patchRequest($this->resource, $this->id);
            break;

            default:
                Console::alert("http method: $httpMethod not supported."); die();
                break;
        }

        $content = json_decode($response->content());

        $assertion = ! isset($content->exception);
        $expect = 'Successful request.';
        $actual = $assertion ? $expect : 'Unsuccessful. Has exception.';

        $this->result($assertion);
        $this->expected($expect);
        $this->actual($actual);

        $this->debug([
            'endpoint'     => $this->endpoint(),
            'request_body' => json_encode($this->body),
            'response_body'=> $content->message ?? str_replace('\/', '/', json_encode($content)),
        ]);

        $this->log();

        $this->assertTrue($assertion);
    }

    protected function modifyRequestBody(&$body)
    {
        if (! in_array($this->httpMethod, ['post', 'patch'])) {
            return;
        }

        $relatedBlacklist = ['box', 'field', 'flow-status', 'flow', 'role', 'step-status', 'theme', 'validation', 'validation-rule'];
        $pluralized = array_map(function ($item) {
            return Str::plural($item);
        }, $relatedBlacklist);

        $relatedBlacklist = array_merge($relatedBlacklist, $pluralized);

        $related = Resources::getRelated($this->resource);
        $related = array_filter($related, function ($value, $key) use ($relatedBlacklist) {
            return ! in_array($value, $relatedBlacklist) && ! in_array($key, $relatedBlacklist);
        }, ARRAY_FILTER_USE_BOTH);

        $this->relationships = $this->relationships ?? $this->generateRelationships($this->resource, $related);

        $body['data']['relationships'] = $this->relationships;
    }
}
