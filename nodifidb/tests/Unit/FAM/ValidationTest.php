<?php

namespace Tests\Unit\FAM;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;

use App\Http\Helpers\JsonApi\ValidatorsHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Kind;
use App\Models\Application\Field;
use App\Models\Application\ValidationRule;
use App\Models\Application\Validation;
use App\Models\Flex\Flow;

use App\Nodifi\ValidationEngine\ValidationEngine;

class ValidationTest extends TenancyTestCase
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
    protected $seeders = ['DatabaseSeeder','FlexSeeder', 'FieldsTableSeeder', 'TestLocalFieldFlowSeeder'];

    const kindId_RequiredByKinds = 14;
    const kindId_IfThenElseCondition = 3;
    const field = 'being_sold_traded';
    const validate = 'being_sold_traded_required';

    private $headers = [
        'Accept' => 'application/vnd.api+json',
        'Content-Type' => 'application/vnd.api+json'
    ];

    protected $resource;
    protected $sortFields;


    public function testStart()
    {
        $this->start();
    }

    // ****** Add your testFunctions here ******************************

    public function testFieldValidationRuleRelationship()
    {
        $fields = Field::get();
        $validationRules = ValidationRule::get();

        $fields[0]->validationRules()->save($validationRules[0]);
        $validationRules[1]->field()->associate($fields[1])->save();

        $validationRule = $fields[0]->validationRules()->get()->where('field_id', $validationRules[0]->field_id);
        $field = $validationRules[1]->field()->get()->where('id', $fields[1]->id);

        $assertion = false; // $validationRule->isNotEmpty() && $field->isNotEmpty(); // this assertion is flawed. Please check the related records exist and test that the assertion fails when they dont 

        if ($assertion) {
            Console::info("Validation Rule:", false);
            Console::log(json_encode($validationRule->load('field')->toArray(), JSON_PRETTY_PRINT), false);
            Console::info("Field:", false);
            Console::log(json_encode($field->load('validationRules')->toArray(), JSON_PRETTY_PRINT), false);
        }

        Console::assertion("Field-ValidationRule Relationship", $assertion, false);

        $this->assertTrue($assertion);
    }
/*

    public function testFieldValidationRelationship()
    {
        // $fields = Field::get();

        $fields = Field::where('name', self::field)->first();
        $validation_rule = ValidationRule::where('name', self::validate)->first();

        $application = new Application();
        $application->save();

        $asset = new Asset();
        $asset->application_id = $application->id;
        $asset->kind_id = self::kindId_RequiredByKinds;
        $asset->save();

        ValidationEngine::validateApplication($application);
        $validation = Validation::first();

        $relation = $validation->validationRule()->first()->field()->associate($fields->find($fields->id));
        $inverse_relation = $fields->first()->validationRules()->first()->with('validations')->find($validation_rule->id);

        $validation_record = $inverse_relation->toArray();
        $relation_record = $relation->toArray();

        $assertion = !empty($validation_record['validations']) && !empty($relation_record['field']);

       	if ($assertion) {

            Console::info("Field:", false);
            Console::log(json_encode($validation_record['validations'], JSON_PRETTY_PRINT), false);
            Console::info("Validation:", false);
            Console::log(json_encode($relation_record['field'], JSON_PRETTY_PRINT), false);
		}

        Console::assertion("Field-Validation Relationship", $assertion, false);

        $this->assertTrue($assertion);
    }

    public function testValidatorRequiredByKinds()
    {
        $application = new Application();
        $application->save();

        $asset = new Asset();
        $asset->application_id = $application->id;
        $asset->asset_description = "Test Assets RequiredByKinds Validator";
        $asset->kind_id = self::kindId_RequiredByKinds;
        $asset->save();

        $kind = Kind::find(self::kindId_RequiredByKinds);

        $required_fields = array();
        $returned_fields_error = array();

        ValidationEngine::validateApplication($application);

        $selectedValidationRules = ValidationRule::where('data', 'like', '%14%')
            ->where('validator', 'RequiredByKinds')
            ->get();

        foreach ($selectedValidationRules as $rules) {
            $field_name = $rules->field()->first()->name;
            if ($asset->$field_name == null)
                array_push($required_fields, $field_name);
        }

        $failedValidations = Validation::where('passed', 0)
            ->where('application_id', $application->id)
            ->get();

        foreach ($failedValidations as $fail) {
            $field_name = $fail->validationRule()->first()->field()->first()->name;
            array_push($returned_fields_error, $field_name);
        }

        $assertion = count($required_fields) === count($returned_fields_error);

        $response = $this->getJson('/api/v1/applications/' . $application->id . '/validations', $this->headers);
        $validationRecordData = CommonHelpers::formatAPIResponse($response, ['rulename','passed','message','created-at']);

        if ($assertion) {

            Console::log("\nResource: Assets - " . $kind->name, false);
            Console::info('[GET] URL: /api/v1/applications/' . $application->id . '/validate', false);
            Console::info('[GET] URL: /api/v1/applications/' . $application->id . '/validations', false);

            Console::log("Asset:", false);
            Console::log(json_encode($asset->application()->associate($application)->toArray(), JSON_PRETTY_PRINT), false);

            Console::log("Validation Rule:", false);
            Console::log(json_encode($selectedValidationRules->pluck('name')->toArray(), JSON_PRETTY_PRINT), false);

            Console::log("API Response:", false);
            Console::log(json_encode($validationRecordData, JSON_PRETTY_PRINT), false);
        }

        Console::assertion("Validator RequiredByKinds", $assertion, false);

        $this->assertTrue($assertion);
    }

    public function testValidatorIfThenElseCondition()
    {
        $application = new Application();
        $application->save();

        $asset = new Asset();
        $asset->application_id = $application->id;
        $asset->kind_id = self::kindId_IfThenElseCondition;
        $asset->asset_description = "Test Assets IfThenElseCondition Validator";
        $asset->financial_institution = 'Other Institution';
        $asset->save();

        $kind = Kind::find(self::kindId_IfThenElseCondition);

        $required_fields = array();
        $returned_fields_error = array();

        ValidationEngine::validateApplication($application);

        $selectedValidationRules = ValidationRule::where('data', 'like', '%3%')
            ->where('validator', 'IfThenElseCondition')
            ->get();

        foreach ($selectedValidationRules as $rules) {
            $field_name = $rules->field()->first()->name;
            if ($asset->$field_name == null)
                array_push($required_fields, $field_name);
        }

        $failedValidations = Validation::where('passed', 0)
            ->where('application_id', $application->id)
            ->get();

        foreach ($failedValidations as $fail) {
            $field_name = $fail->validationRule()->first()->field()->first()->name;
            array_push($returned_fields_error, $field_name);
        }

        $assertion = count($required_fields) === count($returned_fields_error);

        $response = $this->getJson('/api/v1/applications/' . $application->id . '/validations', $this->headers);
        $validationRecordData  = CommonHelpers::formatAPIResponse($response, ['rulename','passed','message','created-at']);

        if ($assertion) {

            Console::log("\nResource: Assets - " . $kind->name, false);
            Console::info('[GET] URL: /api/v1/applications/' . $application->id . '/validate', false);
            Console::info('[GET] URL: /api/v1/applications/' . $application->id . '/validations', false);

            Console::log("Asset:", false);
            Console::log(json_encode($asset->application()->associate($application)->toArray(), JSON_PRETTY_PRINT), false);

            Console::log("Validation Rule:", false);
            Console::log(json_encode($selectedValidationRules->pluck('name')->toArray(), JSON_PRETTY_PRINT), false);

            Console::log("API Response:", false);
            Console::log(json_encode($validationRecordData, JSON_PRETTY_PRINT), false);

        }

        Console::assertion("Validator IfThenElseCondition", $assertion, false);

        $this->assertTrue($assertion);
    }

    public function testFieldFlowRelationship()
    {

        $fields = Field::get();
        $flows = Flow::get();

        $flows[0]->fields()->save($fields[0]);
        $fields[1]->flows()->save($flows[1]);

        $flow = $fields[0]->flows()->get()->where('slug', $flows[0]->slug);
        $field = $flows[1]->fields()->get()->where('name', $fields[1]->name);

        $flowRecord = $flow->map->only(['id', 'slug', 'controller']);
        $fieldRecord = $field->map->only(['id', 'record_type', 'name']);

        $assertion = $field->isNotEmpty() && $flow->isNotEmpty();

        if ($assertion) {

            Console::log("Flow:", false);
            Console::log(json_encode($flowRecord, JSON_PRETTY_PRINT), false);

            Console::log("Field:", false);
            Console::log(json_encode($fieldRecord, JSON_PRETTY_PRINT), false);

        }

        Console::assertion("Flow-Field Relationship", $assertion, false);

        $this->assertTrue($assertion);
    }

    public function testValidationRuleFlowRelationship()
    {

        $flows = Flow::get();
        $validationRules = ValidationRule::get();

        $flows[0]->validationRules()->save($validationRules[0]);
        $validationRules[1]->flows()->save($flows[1]);

        $flow = $validationRules[0]->flows()->get()->where('slug', $flows[0]->slug);
        $validationRule = $flows[1]->validationRules()->get()->where('name', $validationRules[1]->name);

        $flowRecord = $flow->map->only(['id', 'slug', 'controller']);
        $validationRuleRecord = $validationRules->map->only(['id', 'field_id', 'name', 'validator']);

        $assertion = $validationRule->isNotEmpty() && $flow->isNotEmpty();

        if ($assertion) {

            Console::log("Flow:", false);
            Console::log(json_encode($flowRecord, JSON_PRETTY_PRINT), false);

            Console::log("Validation Rules:", false);
            Console::log(json_encode($validationRuleRecord, JSON_PRETTY_PRINT), false);
        }

        Console::assertion("Flow-ValidationRule Relationship", $assertion, false);

        $this->assertTrue($assertion);
    }
*/
    //************************************************************

    public function testEnd() {
        $this->end();
    }
}