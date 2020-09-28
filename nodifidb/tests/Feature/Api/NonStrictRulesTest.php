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

    private $rule;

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

    // public function testValidate()
    // {
    //     $this->createRule();

    //     $this->description("Tests the validate=1 API query parameter using Sample Validator: \n" . json_encode($this->rule, JSON_PRETTY_PRINT));

    //     $this->runFirstScenario('get');
    //     $this->runFirstScenario('patch');
    //     $this->runFirstScenario('post');
    // }

    // public function testWithoutValidate()
    // {
    //     $this->createRule();

    //     $this->description("Tests that non-strict rules aren't run without the validate=1 query parameter");

    //     $this->runSecondScenario('get');
    //     $this->runSecondScenario('patch');
    //     $this->runSecondScenario('post');
    // }

    public function testValidateIncludeValidations()
    {
        $this->createRule();

        $this->description("Tests if both validate=1 and include=validations query parameters in a single request will work.");

        $this->runThirdScenario('get');
        $this->runThirdScenario('patch');
        $this->runThirdScenario('post');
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
        list($content, $record) = $this->scenarioRequest($method, 1);

        $assertion = $record->validations()->get()->count() === 1;
        $expected = 'Has one validation';
        $actual = $assertion ? $expected : 'Has no validation';

        $this->logAndAssert($method, $content, $assertion, $actual, $expected);
    }

    private function runSecondScenario($method)
    {
        list($content, $record) = $this->scenarioRequest($method, 2);

        $assertion = $record->validations()->get()->count() === 0;
        $expected = "No validation";
        $actual = $assertion ? $expected : "Has validation";

        $this->logAndAssert($method, $content, $assertion, $actual, $expected);
    }

    private function runThirdScenario($method)
    {
        list($content, $record) = $this->scenarioRequest($method, 3);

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

    private function scenarioRequest($method, $scenario)
    {
        switch ($scenario) {
            case 1:
                $params = 'validate=1';
                break;

            case 2:
                $params = '';
                break;

            case 3:
                $params = 'validate=1&include=validations';
                break;

            default:
                # code...
                break;
        }

        if (in_array($method, ['get', 'patch'])) {
            $application = FactoryHelpers::makeResource('applications');
            $record = FactoryHelpers::makeResource('assets');
            $record->application()->associate($application)->save();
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
                'exception' => !$assertion ? $content->exception : null,
                'message' => !$assertion ? $content->message : null,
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
}