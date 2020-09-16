<?php

namespace Tests\Unit\FAM;

use Tests\TenancyTestCase;
use App\Http\Helpers\Console;
use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\Tests\FactoryHelpers;

use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\Models\Application\Business;
use App\Models\Application\Address;
use App\Models\Application\Occupancy;
use App\Role;
use App\Models\Application\Kind;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Expense;
use App\Models\Application\Purchase;
use App\Models\Application\Box;
use App\Models\Application\Reference;
use App\Models\Flex\Flow;
use App\Models\Flex\FlowStatus;
use App\Models\Flex\StepStatus;
use App\Nodifi\ValidationEngine\ValidationEngine;
use App\Models\Application\Validation;

class ValidationOKTest extends TenancyTestCase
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
    protected $seeders = ['DatabaseSeeder'];

    private $debug = false;
    
    protected $resources = [
	    
	    [
		  'name' => 'addresses',
		  'model' => 'Address',
		  'app_relationship' => 'addresses',
	    ],
	    [
		  'name' => 'assets',
		  'model' => 'Asset',
		  'app_relationship' => 'assets',
	    ],
	    [
		  'name' => 'boxes',
		  'model' => 'Box',
		  'app_relationship' => 'box',
	    ],
	    [
		  'name' => 'businesses',
		  'model' => 'Business',
		  'app_relationship' => 'businesses',
	    ],
	    [
		  'name' => 'expenses',
		  'model' => 'Expense',
		  'app_relationship' => 'expenses',
	    ],
	    [
		  'name' => 'incomes',
		  'model' => 'Income',
		  'app_relationship' => 'incomes',
	    ],
	    [
		  'name' => 'liabilities',
		  'model' => 'Liability',
		  'app_relationship' => 'liabilities',
	    ],
	    [
		  'name' => 'loans',
		  'model' => 'Loan',
		  'app_relationship' => 'loan',
	    ],
	    [
		  'name' => 'occupancies',
		  'model' => 'Occupancy',
		  'app_relationship' => 'occupancies',
	    ],
	    [
		  'name' => 'parts',
		  'model' => 'Part',
		  'app_relationship' => 'parts',
	    ],
	    [
		  'name' => 'people',
		  'model' => 'Person',
		  'app_relationship' => 'people',
	    ],
	    [
		  'name' => 'purchases',
		  'model' => 'Purchase',
		  'app_relationship' => 'purchases',
	    ],
	    [
		  'name' => 'references',
		  'model' => 'Reference',
		  'app_relationship' => 'references',
	    ]
    ];
    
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

    public function testValidations()
    {
        $app = new Application();
        $app->save();
        
        foreach($this->resources as $resourceConfig) {
        	$result = self::runResourceValidations($app, $resourceConfig, $this->debug);
        	$this->assertTrue($result);
        }
        
        if ($this->databaseSetting == "retain") {
        	Console::h1('Check validations table in database for full output', $this->debug);
        } else {
        	Console::h1('For full output, set $databaseSetting to "retain" in test class, then check validations table in database after running test.', $this->debug);
        }
    }
    
    // ************************************************************

    public function testEnd() {
        $this->end();
    }
    
    public static function runResourceValidations($app, $resourceConfig, $debug)
    {
	    $resourceName = $resourceConfig['name'];
	    $resourceClass = $resourceConfig['model'];
	    $appRelationship = $resourceConfig['app_relationship'];
	    
        Console::h1($resourceClass.' Validations', $debug);
        
        $fullClassPath = 'App\\Models\\Application\\'.$resourceClass;
        
        $kinds = Kind::where('record_type', $resourceName)->get();
        
        if (count($kinds)) {
	        
	        Console::log('Running validation for '.$resourceClass.' kinds:', $debug);
	        
	        Console::log("--------------------", $debug);
	        Console::log("id \t name", $debug);
	        Console::log("-- \t ----", $debug);
	        
	        foreach($kinds as $kind) {
		        
	        	Console::log($kind->id." \t ".$kind->name, $debug);
	        	
	        	$resource = new $fullClassPath();
	        	$resource->kind()->associate($kind); 
				$resource->save();
				$app->{$appRelationship}()->save($resource);
			}
			
	        Console::log("--------------------", $debug);
	        
        } else {
	        Console::log("Running validation (no kinds exist for $resourceName)", $debug);
        	$resource = new $fullClassPath();
			$resource->save();
			$app->{$appRelationship}()->save($resource);
        }
        
  		ValidationEngine::validateResource($app, $resourceName);
      
        // log and assert
        
        $validationErrors = self::getValidations($resourceName);
        self::logResult($validationErrors, $debug);
        
        return !$validationErrors;
    }
    
    public static function getValidations($resourceName)
	{
        return Validation::where('rule_resource', $resourceName)->where('status', '!=', ValidationEngine::status200())->get()->toArray();
    }
    
    public static function logResult($validationErrors, $debug)
	{
		Console::warning("Expected Result: No Validation Errors Found.", $debug);
			
		if ($validationErrors) {
			Console::alert("Actual Result: Validation Errors Found.", $debug);
			Console::log("Validations with Errors:");
			Console::log(json_encode($validationErrors, JSON_PRETTY_PRINT), $debug);
			Console::alert("Unit Test Result: Fail", $debug);
        } else {
			Console::success("Actual Result: No Validation Errors Found.", $debug);
			Console::success("Unit Test Result: Pass", $debug);
        }
        
        return $validationErrors;
    }

}