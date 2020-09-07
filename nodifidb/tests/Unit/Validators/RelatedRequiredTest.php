<?php

namespace Tests\Unit\Validators;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;

class RelatedRequiredTest extends TenancyTestCase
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
    protected $seeders = [/* 'FieldsTableSeeder', 'ValidationRulesTableSeeder' */];

    private $debug = false;

    private $validatorPath = '\\App\\Nodifi\\ValidationEngine\\Validators\\';
    private $validatorName = 'RelatedRequired';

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

        $resource = 'occupancies';
        $relatedResource = 'addresses';
        $relationship = 'address';
        $min = 1;
        $max = 1;

        $rule->resource  = $resource;
        $rule->strict    = '0';
        $rule->level     = 'record';
        $rule->value     = 'validator';
        $rule->name      = 'address_required';
        $rule->validator = $this->validatorName;
        $rule->data      = [
            'related' => [
                'relationship' => $relationship,
                'min' => $min,
                'max' => $max
            ]
        ];

        $rule->save();

        $rules = Resources::getClass('validation-rules');
        $rule = $rules::where('validator', $this->validatorName)->first();

        $validator = $this->getValidatorClass();

		Console::logTitle($this->validatorName);

		// passing scenario
		Console::logScenario("Passing scenario - validatable has exactly one relationship");

		$expectedResult = 1; // pass

        $passingRecord = FactoryHelpers::makeResource($resource);
        $relatedRecord = FactoryHelpers::makeResource($relatedResource);
        $passingRecord->$relationship()->associate($relatedRecord);
        $passingRecord->save();

        $result = $validator->validate($passingRecord, $rule);

		Console::logRule($rule);
		Console::logResult($passingRecord, $result, $expectedResult);

        $this->assertTrue($result);

		// failing scenario

		Console::logScenario("Failing scenario - validatable has no relationship");

		$expectedResult = 0; // fail

        $failingRecord = FactoryHelpers::makeResource($resource);

        $result = $validator->validate($failingRecord, $rule);

		Console::logRule($rule);
		Console::logResult($failingRecord, $result, $expectedResult);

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