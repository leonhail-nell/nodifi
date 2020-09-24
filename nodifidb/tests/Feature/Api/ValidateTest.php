<?php

namespace Tests\Feature\Api;

use Tests\ApiTestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use Illuminate\Support\Facades\DB;

class ValidateTest extends ApiTestCase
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

        Console::h1("Testing Validate param query on an Asset $method request");
        Console::logScenario("Scenario: Will call an asset $method request with a '?validate=1' query param." .
                            "Expects it to have 1 validation record");

        $output = [
            'asset' => $asset->id,
            'validations' => $asset->validations()->get()->pluck('id')
        ];

        Console::info("Test Result", $this->debug);
        Console::log(json_encode($output, JSON_PRETTY_PRINT), $this->debug);

        $assertion = $asset->validations()->get()->count() === 1;

        Console::assertion("Passing", $assertion);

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