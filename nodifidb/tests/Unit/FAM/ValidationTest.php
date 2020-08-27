<?php

namespace Tests\Unit\FAM;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;

use App\Http\Helpers\JsonApi\ValidatorsHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\CommonHelpers;

use Illuminate\Support\Facades\URL;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Kind;
use App\Models\Application\Field;
use App\Models\Application\ValidationRule;
use App\Models\Application\Validation;
use App\Models\Flex\Flow;

use App\Nodifi\ValidationEngine\ValidationEngine;
use League\OAuth2\Server\ResourceServer;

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

        $relation = $validationRules[0]->field()->associate($fields[0]);
        
        $inverse_relation = $fields[0]->with('validationRules')->find($fields[0]->id);
        
        $assertion = isset($relation->field) && isset($inverse_relation->validationRules);


        if ($assertion) {
            Console::info("Field:", false);
            Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
            Console::info("Validation Rule:", false);
            Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
        }

        Console::assertion("Field-ValidationRule Relationship", $assertion, false);

        $this->assertTrue($assertion);
    }

    public function testFieldValidationRelationship()
    {

        $fields = Field::where('name', self::field)->first();
        $validation_rule = ValidationRule::where('name', self::validate)->first();
        // $validation = factory(Resources::getClass('validations'))->create();
        
        $application = new Application();
        $application->save();

        $asset = new Asset();
        $asset->application_id = $application->id;
        $asset->kind_id = self::kindId_RequiredByKinds;
        $asset->save();

        ValidationEngine::validateApplication($application);
        $validation = Validation::get();
        $validation[0]->field_id = $fields->id;
        $validation[0]->save();
        
        $relation = $validation[0]->field()->associate($fields->find($fields->id));
        
        $inverse_relation = $fields->first()->with('validations')->find($fields->id);
        
        // dd($relation->toArray(), $inverse_relation->toArray());
        
        $assertion = isset($relation->field) && isset($inverse_relation->validations);

       	if ($assertion) {
            Console::info("Validation:", false);
            Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
            Console::info("Field:", false);
            Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
		}

        Console::assertion("Field-Validation Relationship", $assertion, false);

        $this->assertTrue($assertion);
    }

    // public function testValidatorRequiredByKinds()
    // {
    //     URL::forceRootUrl("http://".$this->domain);
            
    //     $application = new Application();
    //     $application->save();

    //     $asset = new Asset();
    //     $asset->asset_description = "Test Assets RequiredByKinds Validator";

    //     $asset->application()->associate($application);
    //     $kind = Kind::find(self::kindId_RequiredByKinds);

    //     $asset->kind()->associate($kind);
    //     $asset->save();

    //     $required_fields = array();
    //     $returned_fields_error = array();

    //     ValidationEngine::validateApplication($application);

    //     $selectedValidationRules = ValidationRule::where('data', 'like', '%14%')
    //         ->where('validator', 'RequiredByKinds')
    //         ->get();

    //     foreach ($selectedValidationRules as $rules) {
    //         $field_name = $rules->field()->first()->name;
    //         if ($asset->$field_name == null)
    //             array_push($required_fields, $field_name);
    //     }

    //     $failedValidations = Validation::where('passed', 0)
    //         ->where('application_id', $application->id)
    //         ->get();

    //     foreach ($failedValidations as $fail) {
    //         $field_name = $fail->validationRule()->first()->field()->first()->name;
    //         array_push($returned_fields_error, $field_name);
    //     }

    //     $assertion = count($required_fields) === count($returned_fields_error);

    //     $response = $this->getJson('/api/v1/applications/' . $application->id . '/validations', $this->headers);
    //     $validationRecordData = CommonHelpers::formatAPIResponse($response, ['rule-name','passed','message','created-at']);
        
    //     if ($assertion) {

    //         Console::log("\nResource: Assets - " . $kind->name, false);
    //         Console::info('[GET] URL: /api/v1/applications/' . $application->id . '/validate', false);
    //         Console::info('[GET] URL: /api/v1/applications/' . $application->id . '/validations', false);

    //         Console::log("Asset:", false);
    //         Console::log(json_encode($asset->application()->associate($application)->toArray(), JSON_PRETTY_PRINT), false);

    //         Console::log("Validation Rule:", false);
    //         Console::log(json_encode($selectedValidationRules->pluck('name')->toArray(), JSON_PRETTY_PRINT), false);

    //         Console::log("API Response:", false);
    //         Console::log(json_encode($validationRecordData, JSON_PRETTY_PRINT), false);
    //     }

    //     Console::assertion("Validator RequiredByKinds", $assertion, false);

    //     $this->assertTrue($assertion);
    // }

    // public function testValidatorIfThenElseCondition()
    // {
    //     URL::forceRootUrl("http://".$this->domain);
            
    //     $application = new Application();
    //     $application->save();

    //     $asset = new Asset();
    //     $asset->asset_description = "Test Assets IfThenElseCondition Validator";
    //     $asset->financial_institution = 'Other Institution';

    //     $asset->application()->associate($application);
    //     $kind = Kind::find(self::kindId_IfThenElseCondition);

    //     $asset->kind()->associate($kind);
    //     $asset->save();

    //     $kind = Kind::find(self::kindId_IfThenElseCondition);

    //     $required_fields = array();
    //     $returned_fields_error = array();

    //     ValidationEngine::validateApplication($application);

    //     $selectedValidationRules = ValidationRule::where('data', 'like', '%3%')
    //         ->where('validator', 'IfThenElseCondition')
    //         ->get();

    //     foreach ($selectedValidationRules as $rules) {
    //         $field_name = $rules->field()->first()->name;
    //         if ($asset->$field_name == null)
    //             array_push($required_fields, $field_name);
    //     }

    //     $failedValidations = Validation::where('passed', 0)
    //         ->where('application_id', $application->id)
    //         ->get();

    //     foreach ($failedValidations as $fail) {
    //         $field_name = $fail->validationRule()->first()->field()->first()->name;
    //         array_push($returned_fields_error, $field_name);
    //     }

    //     $assertion = count($required_fields) === count($returned_fields_error);

    //     $response = $this->getJson('/api/v1/applications/' . $application->id . '/validations', $this->headers);
    //     $validationRecordData  = CommonHelpers::formatAPIResponse($response, ['rule-name','passed','message','created-at']);
        
    //     if ($assertion) {

    //         Console::log("\nResource: Assets - " . $kind->name, false);
    //         Console::info('[GET] URL: /api/v1/applications/' . $application->id . '/validate', false);
    //         Console::info('[GET] URL: /api/v1/applications/' . $application->id . '/validations', false);

    //         Console::log("Asset:", false);
    //         Console::log(json_encode($asset->application()->associate($application)->toArray(), JSON_PRETTY_PRINT), false);

    //         Console::log("Validation Rule:", false);
    //         Console::log(json_encode($selectedValidationRules->pluck('name')->toArray(), JSON_PRETTY_PRINT), false);

    //         Console::log("API Response:", false);
    //         Console::log(json_encode($validationRecordData, JSON_PRETTY_PRINT), false);

    //     }

    //     Console::assertion("Validator IfThenElseCondition", $assertion, false);

    //     $this->assertTrue($assertion);
    // }

    public function testFieldFlowRelationship()
    {

        $fields = Field::get();
        $flows = Flow::get();

        $flows[0]->fields()->save($fields[0]);
        $fields[1]->flows()->save($flows[1]);
        
        $field = $flows[0]->fields()->first();
        $flow = $field->flows()->first();

        // $flowRecord = $flow->map->only(['id', 'slug', 'controller']);
        // $fieldRecord = $field->map->only(['id', 'record_type', 'name']);

        $assertion = !empty($field->toArray()) && !empty($flow->toArray());

        if ($assertion) {

            Console::log("Field:", false);
            Console::log(json_encode($field->toArray(), JSON_PRETTY_PRINT), false);

            Console::log("Flow:", false);
            Console::log(json_encode($flow->toArray(), JSON_PRETTY_PRINT), false);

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

        $validationRule = $flows[0]->validationRules()->first();
        $flow = $validationRule->flows()->first();       

        // $flowRecord = $flow->map->only(['id', 'slug', 'controller']);
        // $validationRuleRecord = $validationRules->map->only(['id', 'field_id', 'name', 'validator']);

        $assertion = !empty($validationRule->toArray()) && !empty($flow->toArray());

        if ($assertion) {

            Console::log("Flow:", false);
            Console::log(json_encode($flow->toArray(), JSON_PRETTY_PRINT), false);

            Console::log("Validation Rules:", false);
            Console::log(json_encode($validationRule->toArray(), JSON_PRETTY_PRINT), false);
        }

        Console::assertion("Flow-ValidationRule Relationship", $assertion, false);

        $this->assertTrue($assertion);
    }
    //************************************************************

    public function testEnd() {
        $this->end();
    }
}