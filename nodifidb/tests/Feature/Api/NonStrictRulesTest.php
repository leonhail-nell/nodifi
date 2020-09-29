<?php

namespace Tests\Feature\Api;

use Tests\ApiTestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use Illuminate\Support\Facades\DB;

class NonStrictRulesTest extends ApiTestCase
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

    protected $debug = false;

    private $_scenario;
    private $_scenarioMethod;
    private $_scenarioExpectation;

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

    public function testValidate()
    {
            $this->_scenario = 1;
                $this->createRule();

        $this->description("Tests the validate=1 API query parameter using Sample Validator: \n" . json_encode($this->rule, JSON_PRETTY_PRINT));

        $this->runFirstScenario('get');
        $this->runFirstScenario('patch');
        $this->runFirstScenario('post');
    }

    public function testWithoutValidate()
    {
            $this->_scenario = 2;
                $this->createRule();

        $this->description("Tests that non-strict rules aren't run without the validate=1 query parameter");

        $this->runSecondScenario('get');
        $this->runSecondScenario('patch');
        $this->runSecondScenario('post');
    }

    public function testValidateIncludeValidations()
    {
            $this->_scenario = 3;
        $this->createRule();

        $this->description("Tests if both validate=1 and include=validations query parameters in a single request will work.");

        $this->runThirdScenario('get');
        $this->runThirdScenario('patch');
        $this->runThirdScenario('post');
    }

    public function testLaravelRules()
    {
        $this->_scenario = 4;

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('validation_rules')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->artisan('tenants:seed', [
            '--tenants' => $this->tenant['id'],
            '--class' => 'ValidationRulesTestSeeder',
        ]);

        DB::table('validation_rules')->update([
            'strict' => 0
        ]);

        $rules = Resources::getClass('validation-rules')::select('id', 'field_id', 'name', 'data')->get()->toArray();

        $this->description("Tests Laravel Validator with Non Strict Laravel Rules. The rules for testing are: \n" .  json_encode($rules, JSON_PRETTY_PRINT));

        $this->runFourthScenario('get');
        $this->runFourthScenario('patch');
        $this->runFourthScenario('post');

        $this->runFourthScenario('get', 'failing');
        $this->runFourthScenario('patch', 'failing');
        $this->runFourthScenario('post', 'failing');
    }

    // ************************************************************

    public function testEnd() {
        $this->end();
    }

    /**
     * ========================================================================================================
     */

    private function runFirstScenario($method)
    {
        list($content, $record) = $this->scenarioRequest($method, $this->createRecord($method));

        $assertion = $record->validations()->get()->count() === 1;
        $expected = 'Has one validation';
        $actual = $assertion ? $expected : 'Has no validation';

        $this->logAndAssert($method, $content, $assertion, $actual, $expected);
    }

    private function runSecondScenario($method)
    {
        list($content, $record) = $this->scenarioRequest($method, $this->createRecord($method));

        $assertion = $record->validations()->get()->count() === 0;
        $expected = "No validation";
        $actual = $assertion ? $expected : "Has validation";

        $this->logAndAssert($method, $content, $assertion, $actual, $expected);
    }

    private function runThirdScenario($method)
    {
        list($content, $record) = $this->scenarioRequest($method, $this->createRecord($method));

        // we expect that it'll only have one validations
        $recordValidation = $record->validations()->first();
        $includedValidations = isset($content->included) ?
            array_filter($content->included, function($resource) { return $resource->type == 'validations'; }) :
            null;
        $includedValidations = array_map(function($validation) {
            return ['id' => $validation->id, 'attributes' => $validation->attributes];
        }, $includedValidations);
        $includedValidation = array_pop($includedValidations);

        $assertion = $recordValidation->id == $includedValidation['id'];
        $expected = "Has a validation and that validation's id is equal to the database validation record.";
        $actual = $assertion ? $expected : "Does not have a validation OR ID is not equal to the db validation record.";

        $debug = [
            'endpoint' => "[$method] " . $this->endpoint(),
            // 'request_body' => $this->body,
            'validation_record_id' => $recordValidation->id,
            'response_payload' => [
                'asset_id' => isset($content->data) ? $content->data->id : null,
                'included_validation' => $includedValidation,
                'exception' => !$assertion ? $content->exception : null,
                'message' => !$assertion ? $content->message : null,
            ]
        ];

        $this->logAndAssert($method, $content, $assertion, $actual, $expected, $debug);
    }

    private function runFourthScenario($method, $expectation = 'passing')
    {
        $this->_scenarioMethod = $method;
        $this->_scenarioExpectation = $expectation;
        $updateData = $expectation == 'passing' ? [
            'bank_account_name' => 'Security Bank'
        ] : [
            'asset_description' => ''
        ];
        list($content, $record) = $this->scenarioRequest($method, $this->createRecord($method, $updateData));

        $recordValidations = $record->validations()->select('id', 'passed', 'message')->get();

        $includedValidations = isset($content->included) ?
            array_filter($content->included, function($resource) { return $resource->type == 'validations'; }) :
            null;
        $includedValidations = array_map(function($validation) {
            return ['id' => $validation->id];
        }, $includedValidations);


        if ($expectation == 'passing') {
            $assertion = $recordValidations->count() == 2 && !in_array(0, $recordValidations->pluck('passed')->toArray());
            $expected = "Record has 2 validation records and both are passing.";
            $actual = $assertion ? $expected : "Validations is less than 2 or one or both aren't passing.";
        } else {
            $assertion = $recordValidations->count() == 2 && in_array(0, $recordValidations->pluck('passed')->toArray());
            $expected = "Record has 2 validation records and both are failing.";
            $actual = $assertion ? $expected : "Has No Validation Records or one or both are passing.";
        }

        $debug = [
            'endpoint' => "[$method] " . $this->endpoint(),
            // 'request_body' => $this->body,
            'asset_validations' => $recordValidations->toArray(),
            'response_payload' => [
                'asset' => [
                    'id' => isset($content->data) ? $content->data->id : null,
                    'attributes' => [
                        'asset-description' => isset($content->data) ? json_decode(json_encode($content->data->attributes), true)['asset-description'] : null,
                        'bank-account-name' => isset($content->data) ? json_decode(json_encode($content->data->attributes), true)['bank-account-name'] : null,
                    ],
                    'included_validations' => $includedValidations,
                ],
                'exception' => $content->exception ?? null,
                'message' => $content->message ?? null,
            ]
        ];

        $this->logAndAssert($method, $content, $assertion, $actual, $expected, $debug);
    }

    private function scenarioRequest($method, $record = null)
    {
        switch ($this->_scenario) {
            case 1:
                $params = 'validate=1';
                break;

            case 2:
                $params = '';
                break;

            case 3:
            case 4:
                $params = 'validate=1&include=validations';
                break;

            default:
                # code...
                break;
        }

        switch ($method) {
            case 'get':
                $response = $this->getRequest('assets', $record->id, $params);
                break;

            case 'patch':
                $response = $this->patchRequest('assets', $record->id, $params);
                break;

            case 'post':
                $response = $this->postRequest('assets', $params);
                $data = json_decode($response->content())->data;
                $record = Resources::getClass('assets')::find($data->id);
                break;

            default:
                # code...
                break;
        }

        $content = json_decode($response->content());

        return [$content, $record];
    }

    private function logAndAssert($method, $content, $assertion, $actual, $expected, $debug = [])
    {
        $this->scenario("[$method] Request on Asset Resource");

        $validations = isset($content->data) ? $content->data->relationships->validations->data : null;
        $validations = array_map(function($validation) { return $validation->id; }, $validations);
        $defaultDebug = [
            'endpoint' => "[$method] " . $this->endpoint(),
            // 'request_body' => $this->body,
            'response_payload' => [
                'asset_id' => isset($content->data) ? $content->data->id : null,
                'asset_validation_ids' => $validations,
                'exception' => $content->exception ?? null,
                'message' => $content->message ?? null,
            ]
        ];

        $this->debug($debug ?: $defaultDebug);

        $this->result($assertion);

        $this->expected($expected);
        $this->actual($actual);

        $this->log();

        $this->assertEquals($expected, $actual);
    }

    private function createRule()
    {
        // NOTE - Clean validation_rules so we'll only have one rule
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('validation_rules')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $validationRules = Resources::getModel('validation-rules');
        $rule = new $validationRules();

        $rule->field_id     = 10;
        $rule->resource     = 'assets';
        $rule->strict       = 0;
        $rule->level        = 'field';
        $rule->name         = 'Sample';
        $rule->value        = 'validator';
        $rule->validator    = 'Sample';

        $rule->save();

        $this->rule = $rule;
    }

    protected function generateRequestBody(String $type, String $resource, Int $id = null): Array
    {
        $body = parent::generateRequestBody($type, $resource, $id);

        if ($this->_scenario == 4 && $this->_scenarioMethod != 'get') {
            if ($this->_scenarioExpectation == 'passing') {
                $body['data']['attributes']['bank-account-name'] = 'Banco De Oro';
            } else if ($this->_scenarioExpectation == 'failing') {
                $body['data']['attributes']['asset-description'] = '';
            }
        }

        return $body;
    }

    private function createRecord($method, $updateData = null)
    {
        if (!in_array($method, ['get', 'patch'])) return null;

        $application = FactoryHelpers::makeResource('applications');
        $record = FactoryHelpers::makeResource('assets');
        $record->application()->associate($application)->save();

        if ($updateData)
        {
            foreach($updateData as $field => $value) {
                $record->$field = $value;
            }

            $record->save();
        }

        return $record;
    }
}