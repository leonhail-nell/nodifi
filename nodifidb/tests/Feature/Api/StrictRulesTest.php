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
    private $scenarioNumber;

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

        $rules = Resources::getClass('validation-rules')::join('fields', 'validation_rules.field_id', 'fields.id')
                        ->select('validation_rules.id as rule_id', 'fields.name as field', 'strict', 'data')
                        ->get()->toArray();

        $this->description("Tests strict rules functionality via API with rules: \n" . json_encode($rules, JSON_PRETTY_PRINT));

        $this->runFirstScenario('passing', "Field has value.", 'post');
        $this->runFirstScenario('passing', "Field has value.", 'patch');
        $this->runFirstScenario('failing', "Field is NULL.", 'post');
        $this->runFirstScenario('failing', "Field is NULL.", 'patch');

        $this->runSecondScenario('passing', "Field is in selection.", 'post');
        $this->runSecondScenario('passing', "Field is in selection.", 'patch');
        $this->runSecondScenario('failing', "Field is NOT in selection.", 'post');
        $this->runSecondScenario('failing', "Field is NOT in selection.", 'patch');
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

        $this->artisan('tenants:seed', [
            '--tenants' => $this->tenant['id'],
            '--class' => 'ValidationRulesTestSeeder',
        ]);
    }

    private function runFirstScenario($scenarioType, $scenario, $httpMethod)
    {
        $this->scenarioNumber = 1;
        $this->scenarioType = $scenarioType;

        $this->scenario("[$httpMethod] Asset Description is required. $scenario");

        switch ($httpMethod) {
            case 'post':
                $response = $this->postRequest('assets');
                break;

            case 'patch':
                $resource = FactoryHelpers::makeResource('assets');
                $response = $this->patchRequest('assets', $resource->id);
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
                'asset_id' => isset($content->data) ? $content->data->id : null,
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

    private function runSecondScenario($scenarioType, $scenario, $httpMethod)
    {
        $this->scenarioNumber = 2;
        $this->scenarioType = $scenarioType;

        $this->scenario("[$httpMethod] Bank Account Name must be in [Banco De Oro,Security Bank]. $scenario");

        switch ($httpMethod) {
            case 'post':
                $response = $this->postRequest('assets');
                break;

            case 'patch':
                $resource = FactoryHelpers::makeResource('assets');
                $response = $this->patchRequest('assets', $resource->id);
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
                'asset_id' => isset($content->data) ? $content->data->id : null,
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

        if ($this->scenarioNumber == 1 && $this->scenarioType == 'failing') {
            $body['data']['attributes']['asset-description'] = '';
        }
        else if ($this->scenarioNumber == 1 && $this->scenarioType == 'passing') {
            $body['data']['attributes']['bank-account-name'] = 'Banco De Oro';
        }
        else if ($this->scenarioNumber == 2 && $this->scenarioType == 'passing') {
            $body['data']['attributes']['bank-account-name'] = 'Banco De Oro';
        }


        return $body;
    }
}