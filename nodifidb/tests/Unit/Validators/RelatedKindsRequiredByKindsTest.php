<?php

namespace Tests\Unit\Validators;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;

class RelatedKindsRequiredByKindsTest extends TenancyTestCase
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
    protected $seeders = ['KindsTableSeeder' /* 'FieldsTableSeeder', 'ValidationRulesTableSeeder' */];

    private $debug = false;

    private $validatorPath = '\\App\\Nodifi\\ValidationEngine\\Validators\\';
    private $validatorName = 'RelatedKindsRequiredByKinds';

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

    public function testValidator()
    {
        $rule = Resources::getModel('validation-rules');

        $resource = 'expenses';
        $relatedResource = 'assets';
        $relationship = 'assets';
        $min = 1;
        $max = 1;

        $rule->resource  = $resource;
        $rule->strict    = '0';
        $rule->level     = 'record';
        $rule->value     = 'validator';
        $rule->name      = 'loan_as_guarantor_investment_property_asset_required';
        $rule->validator = $this->validatorName;
        $rule->data      = [
            "validatable" => ["kinds" => ["77", "82"]],
            "related" => [
                "relationship" => "assets",
                "min" => $min,
                "max" => $max,
                "kinds" => ["14", "16"]
            ]
        ];

        $rule->save();

        $rules = Resources::getClass('validation-rules');
        $rule = $rules::where('validator', $this->validatorName)->first();

        $validator = $this->getValidatorClass();

        Console::logTitle($this->validatorName);

        // Passing scenario
        Console::logScenario("Passing scenario - has exactly one relationship");

        $expectedResult = 1; // pass

        $kinds = Resources::getClass('kinds');

        $passingRecord = FactoryHelpers::makeResource($resource);
        $passingRecord->kind()->associate($kinds::find(77))->save();

        $relatedRecord = FactoryHelpers::makeResource($relatedResource);
        $relatedRecord->kind()->associate($kinds::find(14))->save();
        $passingRecord->$relationship()->save($relatedRecord);

        $output = $passingRecord->toArray();
        $output[$relationship] = $passingRecord->$relationship()->first();

        $result = $validator->validate($passingRecord, $rule);

        Console::logRule($rule);
        Console::logResult($passingRecord, $result, $expectedResult);

        // Console::assertion("Passing record: Has one related resource", $result $this->debug);
        // Console::log(json_encode($output, JSON_PRETTY_PRINT), $this->debug);

        $this->assertTrue($result);

        // Failing scenario
        Console::logScenario("Failing scenario - does not have relationship with the right kind");

        $expectedResult = 0; // fail

        $failingRecord = FactoryHelpers::makeResource($resource);
        $failingRecord->kind()->associate($kinds::find(82))->save();

        $relatedRecord = FactoryHelpers::makeResource($relatedResource);
        $relatedRecord->kind()->associate($kinds::find(18))->save();
        $failingRecord->$relationship()->save($relatedRecord);

        $output = $failingRecord->toArray();
        $output[$relationship] = $failingRecord->$relationship()->first();

        $result = $validator->validate($failingRecord, $rule);

        Console::logRule($rule);
        Console::logResult($failingRecord, $result, $expectedResult);

        // Console::assertion("Failing record: No related resource", !$result, $this->debug);
        // Console::log(json_encode($output, JSON_PRETTY_PRINT), $this->debug);

        $this->assertFalse($result);
    }

    // ************************************************************

    public function testEnd() {
        $this->end();
    }

    private function getValidatorClass()
    {
        if (is_null($this->validatorName)) {
            dd('Please set $validatorName in your test!');
        }

        $class = $this->validatorPath . $this->validatorName . 'Validator';

        return new $class();
    }
}