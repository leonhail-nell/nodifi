<?php

namespace Tests\Unit\Fam;

use Tests\TestCase;

use Illuminate\Foundation\Testing\RefreshDatabase;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Field;
use App\Models\Application\ValidationRule;
use App\Models\Application\Validation;
use App\Models\Flex\Flow;

use App\Nodifi\ValidationEngine\ValidationEngine;

use Database\Seeds\Flex\V1\Flows\Flex1Test1\Seeder as Flex1Test1Seeder;

use App\Http\Helpers\Console;

class ValidationTest extends TestCase
{
    use RefreshDatabase;
    
    private static $flows;
    private static $applications;
    private static $assets;
    private static $fields;
    private static $validationRules;
    private static $validations;
    
    public function setUp(): void
    {
        parent::setUp();
        
        $tenantId = '6918d905-e985-42b5-87a0-4bdc83fe43c6';
        
        $tenant = tenancy()->find($tenantId);
        tenancy()->initialize($tenant);
        
        self::$applications = Application::get();
        self::$assets = Asset::get();
        self::$fields = Field::get();
        self::$validationRules = ValidationRule::get();
        self::$flows = Flow::get();
        
    }
    
    public function testFieldValidationRuleRelationship()
    {   
        self::$fields[0]->validationRules()->save(self::$validationRules[0]);
        self::$validationRules[1]->field()->associate(self::$fields[1]);
        
        $validationRule = self::$fields[0]->validationRules()->get()->where('field_id',self::$validationRules[0]->field_id);
        $field = self::$validationRules[1]->field()->get()->where('id',self::$fields[1]->id);
        
        $assertion = $validationRule->isNotEmpty() && $field->isNotEmpty();

        Console::assertion("Field-ValidationRule Relationship", $assertion);

        $this->assertTrue($assertion);
    }
    
    public function testFieldValidationRelationship()
    {  
        $application = null;
        $asset = null;
         
        if(empty(self::$applications->toArray()) || empty(self::$assets->toArray())){
            $application = new Application();
            $application->save();
            
            $application2 = new Application();
            $application2->save();
            
            $asset = new Asset();
            $asset->application_id = 1;
            $asset->kind_id = 14;
            $asset->save();
            
            $asset2 = new Asset();
            $asset2->application_id = 2;
            $asset2->save();
        } else {
            $application = self::$applications->find(1);
            $asset = self::$assets->where('application_id',$application->id)->first();
            $asset->kind_id = 14;
            $asset->save();
        }
        
        ValidationEngine::validateApplication(Application::find(1));
        $validation = Validation::find(1);
         
        $relation = $validation->validationRule()->first()->field()->associate(self::$fields->find(1));
        $inverse_relation = self::$fields->first()->validationRules()->first()->with('validations')->find(1);
        
        $assertion = isset($relation->field) && isset($inverse_relation->validations);
       
        // echo "\n".json_encode($relation->toArray(), JSON_PRETTY_PRINT)."\n";
        // echo "\n".json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT)."\n";

        Console::assertion("Field-Validation Relationship", $assertion);

        $this->assertTrue($assertion);
    }
    
    public function testValidatorRequiredByKinds()
    {
        $application = self::$applications->find(1);
        $asset = self::$assets->where('application_id',$application->id)->first();
        $asset->kind_id = 14;
        $asset->save();
        
        $required_fields = array();
        $returned_fields_error = array();
        
        ValidationEngine::validateApplication($application);
        
        $selectedValidationRules = ValidationRule::where('data','like','%14%')
                                                         ->where('validator','RequiredByKinds')
                                                         ->get();
        
        foreach ($selectedValidationRules as $rules) {
            $field_name = $rules->field()->first()->name;
            if($asset->$field_name == null)
                array_push($required_fields,$field_name);
        }
        
        $failedValidations = Validation::where('passed',0)
                                               ->where('application_id',1)
                                               ->get();
        
        foreach ($failedValidations as $fail) {
            $field_name = $fail->validationRule()->first()->field()->first()->name;
            array_push($returned_fields_error,$field_name);
        }
        
        $assertion = count($required_fields) === count($returned_fields_error);
        
        // echo "\n".json_encode(self::$selectedValidationRules->toArray(), JSON_PRETTY_PRINT)."\n";
        // echo "\n".json_encode(self::$failedValidations->toArray(), JSON_PRETTY_PRINT)."\n";
        
        Console::assertion("Validator RequiredByKinds", $assertion);
        
        $this->assertTrue($assertion);
    }
    
    public function testValidatorIfThenElseCondition()
    {
        $application = self::$applications->find(2);
        $asset = self::$assets->where('application_id',$application->id)->first();
        $asset->kind_id = 3;
        $asset->financial_institution = 'Other Institution';
        $asset->save();
        
        $required_fields = array();
        $returned_fields_error = array();
        
        ValidationEngine::validateApplication($application);
        
        $selectedValidationRules = ValidationRule::where('data','like','%3%')
                                                         ->where('validator','IfThenElseCondition')
                                                         ->get();
        
        foreach ($selectedValidationRules as $rules) {
            $field_name = $rules->field()->first()->name;
            if($asset->$field_name == null)
                array_push($required_fields,$field_name);
        }
        
        $failedValidations = Validation::where('passed',0)
                                               ->where('application_id',2)
                                               ->get();
        
        foreach ($failedValidations as $fail) {
            $field_name = $fail->validationRule()->first()->field()->first()->name;
            array_push($returned_fields_error,$field_name);
        }
        
        $assertion = count($required_fields) === count($returned_fields_error);
        
        // echo "\n".json_encode(self::$selectedValidationRules->toArray(), JSON_PRETTY_PRINT)."\n";
        // echo "\n".json_encode(self::$failedValidations->toArray(), JSON_PRETTY_PRINT)."\n";
        
        Console::assertion("Validator IfThenElseCondition", $assertion);
        
        $this->assertTrue($assertion);
    }
    
    public function testFieldFlowRelationship(){
        
        self::$flows[0]->fields()->save(self::$fields[0]);
        self::$fields[1]->flows()->save(self::$flows[1]);

        $flow = self::$fields[0]->flows()->get()->where('slug', self::$flows[0]->slug);
        $field = self::$flows[1]->fields()->get()->where('name', self::$fields[1]->name);

        $assertion = $field->isNotEmpty() && $flow->isNotEmpty();

        Console::assertion("Flow-Field Relationship", $assertion);

        $this->assertTrue($assertion);
        
    }
    
    public function testValidationRuleFlowRelationship(){
        
        self::$flows[0]->validationRules()->save(self::$validationRules[0]);
        self::$validationRules[1]->flows()->save(self::$flows[1]);

        $flow = self::$validationRules[0]->flows()->get()->where('slug', self::$flows[0]->slug);
        $validationRule = self::$flows[1]->validationRules()->get()->where('name', self::$validationRules[1]->name);

        $assertion = $validationRule->isNotEmpty() && $flow->isNotEmpty();

        Console::assertion("Flow-ValidationRule Relationship", $assertion);

        $this->assertTrue($assertion);
        
    }
    
}
