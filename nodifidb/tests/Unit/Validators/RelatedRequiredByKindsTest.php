<?php

namespace Tests\Unit\Validators;

use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;
use Tests\TenancyTestCase;

class RelatedRequiredByKindsTest extends TenancyTestCase
{
    // See other Variables in Parent Class

    /**
     * Can be set to refresh / delete
     * null - recreates database. basically cleans it up
     * retain - retains data
     * delete - deletes tenant and database.
     */
    protected $databaseSetting;
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = ['KindsTableSeeder' /* 'FieldsTableSeeder', 'ValidationRulesTableSeeder' */];

    protected $debug = false;

    private $validatorPath = '\\App\\Nodifi\\ValidationEngine\\Validators\\';
    private $validatorName = 'RelatedRequiredByKinds';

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

    public function testValidator()
    {
        $rule = Resources::getModel('validation-rules');

        $resource = 'assets';
        $relatedResource = 'businesses';
        $relationship = 'businesses';
        $min = 2;
        $max = 4;
        $validatableKinds = ['10-14', '10-16'];

        $rule->id = 'test-29';
        $rule->resource = $resource;
        $rule->active = '1';
        $rule->strict = '0';
        $rule->level = 'record';
        $rule->value = 'validator';
        $rule->name = 'related_required_by_kinds_unit_test_validator';
        //$rule->name      = 'investment_property_owner_occupied_address_required';
        $rule->validator = $this->validatorName;
        $rule->data = [
            'validatable' => ['kinds' =>  $validatableKinds],
            'related' => [
                'relationship' => $relationship,
                'min' => $min,
                'max' => $max,
            ],
        ];

        $rule->save();

        $validator = $this->getValidatorClass();

        Console::logTitle($this->validatorName);

        $validatable_kinds_string = implode(',', $validatableKinds);

        // Passing scenario
        Console::logScenario("Passing scenario - Has validatable of kinds $validatable_kinds_string with related record count within $min and $max records");

        $expectedResult = true; // pass

        $kinds = Resources::getClass('kinds');

        $passingRecord = FactoryHelpers::makeResource($resource);
        $passingRecord->kind()->associate($kinds::resource('assets', 14))->save();

        for ($count = 1; $count <= $min + 1; $count++) {
            $relatedRecord = FactoryHelpers::makeResource($relatedResource);
            $passingRecord->$relationship()->save($relatedRecord);
        }

        $result = $validator->validate($passingRecord, $rule);

        $output = $this->makeOutput($resource, $passingRecord, $relationship);
        //$output[$relationship] = $passingRecord->$relationship()->get();

        Console::logRule($resource, $rule);
        Console::logResult($output, $result, $expectedResult);

        $this->assertEquals($expectedResult, $result);

        // ----------------------

        Console::logScenario("Passing scenario - testing validatable kind(s) other than kind(s) $validatable_kinds_string [validation should pass, as validatable does not match a kind]");

        $passingRecord = FactoryHelpers::makeResource($resource);
        $passingRecord->kind()->associate($kinds::resource('expenses', 18))->save();

        /*

                // In this test, we're testing that validatables pass unconditionally (if they do not match any kinds in the validatable.kind data)
                // So to isolate this logic, we want the test to otherwise fail, hence we do not add any related resources.
                // e.g. even though the validator is expecting min 2 of resources (and this validatable has 0), the validatable is not of the kind that is under validation, so it passes by default.

                for($count = 1; $count <= $min + 1; $count++)
                {
                    $relatedRecord = FactoryHelpers::makeResource($relatedResource);
                    $passingRecord->$relationship()->save($relatedRecord);
                }
        */

        $result = $validator->validate($passingRecord, $rule);

        $output = $this->makeOutput($resource, $passingRecord, $relationship);
        //$output[$relationship] = $passingRecord->$relationship()->get();

        Console::logRule($resource, $rule);
        Console::logResult($output, $result, $expectedResult);

        $this->assertEquals($expectedResult, $result);

        // Failing scenario

        $expectedResult = false; // fail

        // ----------------------

        Console::logScenario("Failing scenario - testing for validatable kind(s) $validatable_kinds_string related.min [Has less than $min related records]");

        $failingRecord = FactoryHelpers::makeResource($resource);
        $failingRecord->kind()->associate($kinds::resource('assets', 14))->save();

        for ($count = 1; $count <= $min - 1; $count++) {
            $relatedRecord = FactoryHelpers::makeResource($relatedResource);
            $failingRecord->$relationship()->save($relatedRecord);
        }

        $result = $validator->validate($failingRecord, $rule);

        $output = $this->makeOutput($resource, $failingRecord, $relationship);
        //$output[$relationship] = $failingRecord->$relationship()->get();

        Console::logRule($resource, $rule);
        Console::logResult($output, $result, $expectedResult);

        $this->assertEquals($expectedResult, $result);

        // ----------------------

        Console::logScenario("Failing scenario - testing for validatable kind(s) $validatable_kinds_string related.max [Has more than $max related records]");

        $failingRecord = FactoryHelpers::makeResource($resource);
        $failingRecord->kind()->associate($kinds::resource('assets', 14))->save();

        for ($count = 1; $count <= $max + 1; $count++) {
            $relatedRecord = FactoryHelpers::makeResource($relatedResource);
            $failingRecord->$relationship()->save($relatedRecord);
        }

        $result = $validator->validate($failingRecord, $rule);

        $output = $this->makeOutput($resource, $failingRecord, $relationship);
        //$output[$relationship] = $failingRecord->$relationship()->get();

        Console::logRule($resource, $rule);
        Console::logResult($output, $result, $expectedResult);

        $this->assertEquals($expectedResult, $result);
    }

    // ************************************************************

    public function testEnd()
    {
        $this->end();
    }

    private function getValidatorClass()
    {
        if (is_null($this->validatorName)) {
            dd('Please set $validatorName in your test!');
        }

        $class = $this->validatorPath.$this->validatorName.'Validator';

        return new $class();
    }

    private function makeOutput($resource, $record, $relationship)
    {
        return [
            $resource => [
                'id' => $record->id,
                'kind_id' => $record->kind()->first()->id,
                $relationship => [
                    'count' => $record->$relationship()->get()->count(),
                    'ids' => $record->$relationship()->get()->pluck('id'),
                ],
            ],
        ];
    }
}
