<?php

namespace Tests\Unit\Fam;

use Tests\TestCase;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Kind;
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
    
    const kindId_RequiredByKinds = 14;
    const kindId_IfThenElseCondition = 3;
    
    private $headers = [
        'Accept' => 'application/vnd.api+json',
        'Content-Type' => 'application/vnd.api+json'
    ];
    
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
        
        URL::forceRootUrl("http://validationtest.nodifidb.test");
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
        
        $application = new Application();
        $application->save();
        
        $asset = new Asset();
        $asset->application_id = $application->id;
        $asset->kind_id = self::kindId_RequiredByKinds;
        $asset->save();
        
        ValidationEngine::validateApplication($application);
        $validation = Validation::first();
         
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
        
        Console::info("\nResource: Assets - ".$kind->name);
        Console::info('[GET] URL: /api/v1/applications/'.$application->id.'/validate');
        Console::info('[GET] URL: /api/v1/applications/'.$application->id.'/validations');
        
        Console::log("Asset:");
        dump($asset->application()->associate($application)->toArray());
        
        Console::log("Validation Rule:");
        dump($selectedValidationRules->toArray());
        
        $response = $this->getJson('/api/v1/applications/'.$application->id.'/validations', $this->headers);
        
        Console::log("Response:");
        dump(json_decode($response->content()));
        
        Console::assertion("Validator RequiredByKinds", $assertion);
        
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
        
        Console::info("\nResource: Assets - ".$kind->name);
        Console::info('[GET] URL: /api/v1/applications/'.$application->id.'/validate');
        Console::info('[GET] URL: /api/v1/applications/'.$application->id.'/validations');
        
        Console::log("Asset:");
        dump($asset->application()->associate($application)->toArray());
        
        Console::log("Validation Rule:");
        dump($selectedValidationRules->toArray());
        
        $response = $this->getJson('/api/v1/applications/'.$application->id.'/validations', $this->headers);
        
        Console::log("Response:");
        dump(json_decode($response->content()));
        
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
