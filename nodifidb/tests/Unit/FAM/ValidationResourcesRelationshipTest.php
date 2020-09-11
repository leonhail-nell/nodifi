<?php

namespace Tests\Unit;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\Tests\FactoryHelpers;
use App\Models\Application\Validation;
use App\Nodifi\ValidationEngine\ValidationEngine;

class ValidationResourcesRelationshipTest extends TenancyTestCase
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

    public function testSomething() {
        // $this->associateToValidation('applications'); // applications has a relationship but it is not a validatable, so we cant test it via this approach
        $this->associateToValidation('addresses');
        $this->associateToValidation('boxes');
        $this->associateToValidation('assets');
        $this->associateToValidation('businesses');
        $this->associateToValidation('people');
        $this->associateToValidation('incomes');
        $this->associateToValidation('expenses');
        $this->associateToValidation('liabilities');
        $this->associateToValidation('loans');
        $this->associateToValidation('occupancies');
        $this->associateToValidation('parts');
        $this->associateToValidation('purchases');
        $this->associateToValidation('references');
    }

    // ************************************************************

    public function testEnd() {
        $this->end();
    }
    
    private function associateToValidation($resource)
    {
        // This ctr will be the number of validation you want to create every resource
        $validation_ctr = 3;
        
        $record = FactoryHelpers::makeResource($resource);
        
        while($validation_ctr != 0) {
            $this->createValidation($resource, $record);
            $validation_ctr--;
        }
        
        $validations = Validation::where('validatable_type',$resource);
        
        $validationFromRecord = $this->makeOutput($resource, $record);
        $recordFromValidation = $this->makeOutput($resource, $validations->get(), 1);
        
        Console::info(ucfirst($resource)."-Validation:", $this->debug);
        Console::log(json_encode($validationFromRecord,JSON_PRETTY_PRINT), $this->debug);
        
        Console::info("Validation-".ucfirst($resource).":", $this->debug);
        Console::log(json_encode($recordFromValidation,JSON_PRETTY_PRINT), $this->debug);
        
        $assertion = (isset($record->validations) && isset($validations->first()->validatable));
        
        $this->assertTrue($assertion);
        
    }
    
    private function createValidation($resource, $record)
    {
        $validationRule = FactoryHelpers::makeResource('validation-rules');
        $validationRule->resource = $resource;
        $validationRule->save();
        
        $validation = new Validation();
        $validation->rule_resource = $validationRule->resource;
        $validation->rule_name = $validationRule->name;
        $validation->rule_level = $validationRule->level;
        $validation->passed = 1;
        $validation->status = ValidationEngine::status200();
        $validation->message = "Validation passed.";
        $validation->validationRule()->associate($validationRule);
        $validation->validatable()->associate($record);
        $validation->save();
        
    }
    
    private function makeOutput($resource, $record, $is_inverse=false)
    {
        if(!$is_inverse){
            
            return [
                $resource => [
                    'id' => $record->id,
                    'validations' => [
                        'ids'            => $record->validations->pluck('id')->toArray(),
                        'validatable_id' => array_unique($record->validations->pluck('validatable_id')->toArray())[0],
                        'validatable_type' => array_unique($record->validations->pluck('validatable_type')->toArray())[0]
                    ]
                ]
            ];
            
        } else {
            
            return [
                'validations' => [
                    'id'             => $record[1]->id,
                    'validatable_id' => $record[1]->validatable_id,
                    'validatable_type' => $record[1]->validatable_type,
                    'validatable' => [
                            $resource => [
                                'id' => $record[1]->validatable->id
                            ]
                    ]
                ]
                
            ];
        }
        
    }
}