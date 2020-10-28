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
    protected $databaseSetting;
    // Sometimes there's an issue where there are too many db connections,
    // Set this to true if you encouter it.
    protected $persistentConnection = false;
    // Add other seeders to be run on tenant here
    protected $seeders = ['KindsTableSeeder' /* 'FieldsTableSeeder', 'ValidationRulesTableSeeder' */];

    protected $debug = false;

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

        $resource = 'assets';
        $relatedResource = 'incomes';
        $relationship = 'incomes';
        $validatableKinds = ['10-3', '10-4', '10-5', '10-8', '10-9', '10-10', '10-11'];
        $relatedKinds = ['12-3', '12-4', '12-5', '12-6', '12-7', '12-8'];
        $wrongRelatedKinds = ['1-2', '2-2', '3-2', '4-2', '5-2', '6-2'];
        $min = 2;
        $max = 4;

        $rule->id        = 'test-29';
        $rule->resource  = $resource;
        $rule->active    = '1';
        $rule->strict    = '0';
        $rule->level     = 'record';
        $rule->value     = 'validator';
        $rule->name      = 'related_kinds_required_by_kinds_unit_test';
        $rule->validator = $this->validatorName;
        $rule->data      = [
            "validatable" => ["kinds" => $validatableKinds],
            "related" => [
                "relationship" => $relationship,
                "min" => $min,
                "max" => $max,
                "kinds" => $relatedKinds
            ]
        ];

        $rule->save();

        $validator = $this->getValidatorClass();
        $kinds = Resources::getClass('kinds');

        Console::logTitle($this->validatorName);

        // Passing scenario
        $expectedResult = true;

        $validatableKindsStr = json_encode($validatableKinds);
        $relatedKindsStr = json_encode($relatedKinds);

        // Scenario 1 -------------------------------------------------------

        Console::logScenario("Passing scenario: \n" .
            "1) The Asset Record has a kind $validatableKindsStr that has incomes records with kinds $relatedKindsStr\n" .
            "2) The number of these incomes records related to the Asset record is within the min: $min and max: $max range"
        );

        $passingRecord = FactoryHelpers::makeResource($resource);
        $passingRecord->kind()->associate($kinds::resource('assets', 3))->save();

        for($count = 1; $count < $max; $count++)
        {
            $kind_id = $relatedKinds[$count - 1];
            $relatedRecord = FactoryHelpers::makeResource($relatedResource);
            $relatedRecord->kind()->associate($kinds::find($kind_id))->save();
            $passingRecord->$relationship()->save($relatedRecord);
        }

        $output = $this->makeOutput($resource, $passingRecord, $relationship, $relatedKinds);

        $result = $validator->validate($passingRecord, $rule);

        Console::logRule($resource, $rule);
        Console::logResult($output, $result, $expectedResult);

        $this->assertEquals($expectedResult, $result);

        // Failing scenario
        $expectedResult = false;

        // Scenario 1 -------------------------------------------------------

        Console::logScenario("Failing scenario: \n" .
            "1) The Asset Record has a kind $validatableKindsStr that has incomes records with kinds $relatedKindsStr\n" .
            "2) The number of these incomes records related to the Asset record is BELOW the min: $min (out of range) " .
            "although the total number of connected incomes records is within range."
        );

        $failingRecord = FactoryHelpers::makeResource($resource);
        $failingRecord->kind()->associate($kinds::resource('assets', 4))->save();

        for($count = 1; $count < $max; $count++)
        {
            $kind_id = ($count < $min) ? $relatedKinds[$count - 1] : $wrongRelatedKinds[$count - 1];

            $relatedRecord = FactoryHelpers::makeResource($relatedResource);
            $relatedRecord->kind()->associate($kinds::find($kind_id))->save();
            $failingRecord->$relationship()->save($relatedRecord);
        }

        $output = $this->makeOutput($resource, $failingRecord, $relationship, $relatedKinds);

        $result = $validator->validate($failingRecord, $rule);

        Console::logRule($resource, $rule);
        Console::logResult($output, $result, $expectedResult);

        $this->assertEquals($expectedResult, $result);

        // Scenario 2 -------------------------------------------------------

        Console::logScenario("Failing scenario: \n" .
            "1) The Asset Record has a kind $validatableKindsStr that has incomes records with kinds $relatedKindsStr\n" .
            "2) The number of these incomes records related to the Asset record is ABOVE the max: $max (out of range)"
        );

        $failingRecord = FactoryHelpers::makeResource($resource);
        $failingRecord->kind()->associate($kinds::resource('assets', 5))->save();

        for($count = 1; $count <= $max + 1; $count++)
        {
            $kind_id = $relatedKinds[$count - 1];

            $relatedRecord = FactoryHelpers::makeResource($relatedResource);
            $relatedRecord->kind()->associate($kinds::find($kind_id))->save();
            $failingRecord->$relationship()->save($relatedRecord);
        }

        $output = $this->makeOutput($resource, $failingRecord, $relationship, $relatedKinds);

        $result = $validator->validate($failingRecord, $rule);

        Console::logRule($resource, $rule);
        Console::logResult($output, $result, $expectedResult);

        $this->assertEquals($expectedResult, $result);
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

    private function makeOutput($resource, $record, $relationship, $relatedKinds)
    {
        $relationshipRecords = $record->$relationship()->get();
        $totalRelatinoshipCount = $relationshipRecords->count();
        $rightRelationshipsCount = $relationshipRecords->whereIn('kind_id', $relatedKinds)->count();

        $relationshipsData = array_map(function($record) {
            return [
                'id' => $record['id'],
                'kind_id' => $record['kind_id']
            ];
        }, $relationshipRecords->toArray());

        return [
            $resource => [
                'id' => $record->id,
                'kind_id' => $record->kind()->first()->id,
                $relationship => [
                    'total_count' => $totalRelatinoshipCount,
                    'related_kinds_count' => $rightRelationshipsCount,
                    'data' => $relationshipsData,
                ]
            ]
        ];
    }
}