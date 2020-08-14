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
    
    
    protected $tenant;
    protected $domain;
    protected $subDomain = 'phpunit';
    // May Add other seeder classes here for tenant
    protected $seeders = ['LocalUserSeeder', 'FlexSeeder','FieldsTableSeeder','TestLocalFieldFlowSeeder'];
    
    /**
     * @param String $databaseSetting This runs AFTER all the TESTS
     * null - removes all data
     * retain - retains data
     * delete - deletes tenant and database
     */
    protected $databaseSetting = 'retain';
    // Sometimes there's an issue where there are too many db connections,
    // Set to true if you encouter it.
    protected $persistentConnection = false;

    // MYSQL's default max connections is 151
    // const DEFAULT_MAX_CONNECTIONS = 151;
    // const MAX_CONNECTIONS = 1000;
    
    const kindId_RequiredByKinds = 14;
    const kindId_IfThenElseCondition = 3;
    
    private $headers = [
        'Accept' => 'application/vnd.api+json',
        'Content-Type' => 'application/vnd.api+json'
    ];
    
    public function setUp(): void
    {
        parent::setUp();
        
		$this->domain = $this->subDomain .".". config('tenancy.central_domain');

        try {
            $tenant = tenancy()->findByDomain($this->domain);
            
        } catch(\Exception $ex) {
            $tenant = tenancy()->create($this->domain);
        }

        tenancy()->initialize($tenant);

        $this->tenant = $tenant;
        
        URL::forceRootUrl("http://".$this->domain);
    }
    
    public function testStart(){
        $this->artisan('tenants:migrate-fresh', ['--tenants' => $this->tenant['id']]);
        $this->artisan('tenants:seed', ['--tenants' => $this->tenant['id']]);
        
        foreach($this->seeders as $seeder) {
            $this->artisan('tenants:seed', ['--class' => $seeder, '--tenants' => $this->tenant['id']]);
        }
        
        Console::info("************ Tenant ({$this->domain}) Started ************************");

        $this->assertTrue(true);
    }
    
    public function testFieldValidationRuleRelationship()
    {   
        $fields = Field::get();
        $validationRules = ValidationRule::get();
        
        $fields[0]->validationRules()->save($validationRules[0]);
        $validationRules[1]->field()->associate($fields[1]);
        
        $validationRule = $fields[0]->validationRules()->get()->where('field_id',$validationRules[0]->field_id);
        $field = $validationRules[1]->field()->get()->where('id',$fields[1]->id);
        
        $assertion = $validationRule->isNotEmpty() && $field->isNotEmpty();

        Console::assertion("Field-ValidationRule Relationship", $assertion);

        $this->assertTrue($assertion);
    }
    
    public function testFieldValidationRelationship()
    {  
        $fields = Field::get();
        
        $application = new Application();
        $application->save();
        
        $asset = new Asset();
        $asset->application_id = $application->id;
        $asset->kind_id = self::kindId_RequiredByKinds;
        $asset->save();
        
        ValidationEngine::validateApplication($application);
        $validation = Validation::first();
         
        $relation = $validation->validationRule()->first()->field()->associate($fields->find(1));
        $inverse_relation = $fields->first()->validationRules()->first()->with('validations')->find(1);
        
        $assertion = isset($relation->field) && isset($inverse_relation->validations);
			
		// START - Dave's temporary testing code //////////////////////////////////////////////////	
		
		Console::alert(isset($inverse_relation->validations));
		Console::warning($inverse_relation->validations);
       
       	if ($assertion) {
			Console::info("Field:", false);
			Console::log(json_encode($relation->toArray(), JSON_PRETTY_PRINT), false);
			Console::info("Validation:", false);
			Console::log(json_encode($inverse_relation->toArray(), JSON_PRETTY_PRINT), false);
		}
		
		// END - Dave's temporary testing code //////////////////////////////////////////////////	
       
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
                                               ->where('application_id',$application->id)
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
        dump($selectedValidationRules->pluck('name')->toArray());
        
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
                                               ->where('application_id',$application->id)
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
        dump($selectedValidationRules->pluck('name')->toArray());
        
        $response = $this->getJson('/api/v1/applications/'.$application->id.'/validations', $this->headers);
        
        Console::log("Response:");
        dump(json_decode($response->content()));
        
        Console::assertion("Validator IfThenElseCondition", $assertion);
        
        $this->assertTrue($assertion);
    }
    
    public function testFieldFlowRelationship(){
        
        $fields = Field::get();
        $flows = Flow::get();
        
        $flows[0]->fields()->save($fields[0]);
        $fields[1]->flows()->save($flows[1]);

        $flow = $fields[0]->flows()->get()->where('slug', $flows[0]->slug);
        $field = $flows[1]->fields()->get()->where('name', $fields[1]->name);

        $assertion = $field->isNotEmpty() && $flow->isNotEmpty();

        Console::assertion("Flow-Field Relationship", $assertion);

        $this->assertTrue($assertion);
        
    }
    
    public function testValidationRuleFlowRelationship(){
        
        $flows = Flow::get();
        $validationRules = ValidationRule::get();
        
        $flows[0]->validationRules()->save($validationRules[0]);
        $validationRules[1]->flows()->save($flows[1]);

        $flow = $validationRules[0]->flows()->get()->where('slug', $flows[0]->slug);
        $validationRule = $flows[1]->validationRules()->get()->where('name', $validationRules[1]->name);

        $assertion = $validationRule->isNotEmpty() && $flow->isNotEmpty();

        Console::assertion("Flow-ValidationRule Relationship", $assertion);

        $this->assertTrue($assertion);
        
    }
    
    public function testEnd(){
        switch($this->databaseSetting)
        {
            case 'retain':
                $message = "{$this->domain} data retained.";
            break;

            case 'delete':
                config([
                    'tenancy.queue_database_deletion' => false,
                    'tenancy.delete_database_after_tenant_deletion' => true,
                ]);

                tenancy()->findByDomain($this->domain)->delete();

                $message = "{$this->domain} deleted.";
            break;

            default:
                $this->artisan('tenants:migrate-fresh', ['--tenants' => $this->tenant['id']]);

                $message = "{$this->domain} data removed.";
            break;
        }

        Console::info("\n\n************ TESTS DONE: $message ************************");
        $this->assertTrue(true);
    }
    
}
