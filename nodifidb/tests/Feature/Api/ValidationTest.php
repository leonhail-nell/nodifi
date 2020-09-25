<?php

namespace Tests\Feature\Api;

use Tests\ApiTestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use Illuminate\Support\Facades\DB;

class ValidationTest extends ApiTestCase
{
    // See other Variables in Parent Class

	/**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = 'retain';
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = [];

    private $debug = false;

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
        $this->strictRules('POST');
        $this->strictRules('PATCH');
    }

    public function testValidate()
    {
        $this->createRule();

        $this->validateRequest('GET');
        $this->validateRequest('PATCH');
        $this->validateRequest('POST');
    }

    // ************************************************************

    public function testEnd() {
        $this->end();
    }

    private function strictRules($method)
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('validation_rules')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $validationRules = Resources::getModel('validation-rules');
        $rule = new $validationRules();

        $rule->field_id     = 46; // business_legal_name
        $rule->resource     = 'businesses';
        $rule->strict       = 1;
        $rule->level        = 'field';
        $rule->name         = 'Sample';
        $rule->value        = 'required';

        $rule->save();

        // With Business Legal Name

        $this->strictRuleScenario('POST', 'Business Legal Name is required. Field has value.', 'passing');
        $this->strictRuleScenario('PATCH', 'Business Legal Name is required. Field has value.', 'passing');

        // Without Business Legal Name

        $this->strictRuleScenario('POST', 'Business Legal Name is required. Field is NULL.', 'failing');
        $this->strictRuleScenario('PATCH', 'Business Legal Name is required. Field is NULL.', 'failing');
    }

    private function strictRuleScenario($method, $scenario, $type)
    {
        $id = null;
        if ($method == 'PATCH') {
            $record = FactoryHelpers::makeResource('businesses');
            $id = $record->id;
        }

        $api = $this->generateApiUrl('', 'businesses', $id);
        $body = $this->generateRequestBody(strtolower($method), 'businesses', $id);

        if ($type == 'failing') {
            $body['data']['attributes']['business-legal-name'] = null;
        }

        Console::h1("Testing Strict Rule via API", $this->debug);
        Console::logScenario("[$method] Scenario: $scenario. \n" . url()->current() , $this->debug);

        switch ($method) {
            case 'POST':
                $response = $this->postJson($api, $body, $this->headers());
                break;

            case 'PATCH':
                $response = $this->patchJson($api, $body, $this->headers());
                break;

            default:
                # code...
                break;
        }

        $content = json_decode($response->content());

        $assertion = !isset($content->exception);
        $expected = ($type == 'passing') ? 1 : 0;
        $result = $assertion ? 1 : 0;

        $assertion = $expected === $result;

        Console::info("Request Body:", $this->debug);
        Console::log(json_encode($body, JSON_PRETTY_PRINT), $this->debug);

        Console::log("Expected: $expected", $this->debug);
        Console::log("Actual: $result", $this->debug);
        Console::assertion("Passing", $assertion, $this->debug);

        $this->refreshURL();

        $this->assertEquals($expected, $result);
    }

    /**
     * ========================================================================================================
     */

    private function validateRequest($method)
    {
        if (in_array($method, ['GET', 'PATCH'])) {
            $application = FactoryHelpers::makeResource('applications');
            $asset = FactoryHelpers::makeResource('assets');
            $asset->application()->associate($application)->save();
        }

        switch ($method) {
            case 'GET':
                $this->getRequest('assets', $asset->id, 'validate=1');
                break;

            case 'PATCH':
                $this->patchRequest('assets', $asset->id, 'validate=1');
                break;

            case 'POST':
                $response = $this->postRequest('assets', 'validate=1');
                $data = json_decode($response->content())->data;
                $asset = Resources::getClass('assets')::find($data->id);
                break;

            default:
                # code...
                break;
        }

        Console::h1("Testing Validate param query on an Asset $method request", $this->debug);
        Console::logScenario("Scenario: Will call an asset $method request with a '?validate=1' query param." .
                            "Expects it to have 1 validation record", $this->debug);

        $output = [
            'asset' => $asset->id,
            'validations' => $asset->validations()->get()->pluck('id')
        ];

        Console::info("Test Result", $this->debug);
        Console::log(json_encode($output, JSON_PRETTY_PRINT), $this->debug);

        $assertion = $asset->validations()->get()->count() === 1;

        Console::assertion("Passing", $assertion, $this->debug);

        $this->assertTrue($assertion);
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
    }
}