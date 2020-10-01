<?php

namespace Tests\Feature\Api;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use Illuminate\Support\Facades\DB;
use Tests\ApiTestCase;

class StrictRulesTest extends ApiTestCase
{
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

    private $rule;
    private $scenarioType;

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

    public function testStrictRules()
    {
        $this->createRule();

        $this->description("Tests strict rules functionality via API with rule: \n" . json_encode($this->rule, JSON_PRETTY_PRINT));

        $this->runScenario('passing', "Field has value.", 'post');
        $this->runScenario('passing', "Field has value.", 'patch');

        $this->runScenario('failing', "Field is NULL.", 'post');
        $this->runScenario('failing', "Field is NULL.", 'patch');
    }

    // ************************************************************

    public function testEnd() {
        $this->end();
    }

    private function createRule()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('validation_rules')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $validationRules = Resources::getModel('validation-rules');
        $rule = new $validationRules();

        $rule->id           = 'test-29';
        $rule->field_id     = '5-1'; // business_legal_name
        $rule->resource     = 'businesses';
        $rule->strict       = 1;
        $rule->level        = 'field';
        $rule->name         = 'Sample';
        $rule->value        = 'required';
        $rule->validator    = 'Sample';
        $rule->data         = [];

        $rule->save();

        $this->rule = $rule;
    }

    private function runScenario($scenarioType, $scenario, $httpMethod, $id = null)
    {
        $this->scenarioType = $scenarioType;

        $this->scenario("[$httpMethod] Business Legal Name is required. $scenario");

        switch ($httpMethod) {
            case 'post':
                $response = $this->postRequest('businesses');
                break;

            case 'patch':
                $resource = FactoryHelpers::makeResource('businesses');
                $response = $this->patchRequest('businesses', $resource->id);
                break;

            default:
                # code...
                break;
        }

        $content = json_decode($response->content());

        $assertion = !isset($content->exception);
        $expected = ($this->scenarioType == 'passing') ? 'Exception is null' : 'Exception is NOT null';
        $actual = $assertion ?  'Exception is null' : 'Exception is NOT null';

        $this->debug([
            'endpoint' => "[$httpMethod] " . $this->endpoint(),
            'request_body' => $this->body,
            'response_payload' => [
                'business_id' => isset($content->data) ? $content->data->id : null,
                'exception' => !$assertion ? $content->exception : null,
                'message' => !$assertion ? $content->message : null,
            ]
        ]);

        $this->result($assertion);

        $this->expected($expected);
        $this->actual($actual);

        $this->log();

        $this->assertEquals($expected, $actual);
    }

    protected function generateRequestBody(String $type, String $resource, Int $id = null): Array
    {
        $body = parent::generateRequestBody($type, $resource, $id);

        if ($this->scenarioType == 'failing') {
            $body['data']['attributes']['business-legal-name'] = null;
        }

        return $body;
    }
}