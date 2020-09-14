<?php

namespace App\Http\Controllers\Test;

use App\Tenant;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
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


class ValidationTestController extends Controller
{

    /**
     * Basic examples for showing relationships
     *
     * @return Response
     */
    public function index()
    {
	    // reset
	    
	    Validation::query()->truncate();
	    
	    $kinds = Kind::where('record_type', 'businesses')->get();
	    
	    dd($kinds->toArray());
	    
	    // create application
		
        $app = new Application();
        $app->save();
        
	    // test
	    
	    $result = [];
	    
		$result[] = $this->testAssetKind5($app);
		$result[] = $this->testAssetKind14($app);
		$result[] = $this->testBusinessKind51($app);
		
		dd($result);
    }
    
    ///////////////////////////////////////////////////////////////
    
    // Asset Tests 
    
    ///////////////////////////////////////////////////////////////
    
    protected function testAssetKind5($app) {
	    
		// create asset
		
        $resource = new Asset();
        
        // set conditionals to test rule
        
        $resource->kind()->associate(Kind::find(5));
        $resource->financial_institution = "Other Institution";
        $resource->save();
        
        // relate asset to application
           
  		$app->assets()->save($resource);
          
          // run validation on asset
          
  		ValidationEngine::validateResource($app, 'assets', $resource->id);
      
        $validations = $resource->validations()->select('status', 'passed', 'message')->get()->toJson();
        
        dd($validations);
      
  		return $this->vResult($app);
    
    }
        
    protected function testAssetKind14($app) {
	    
		// create asset
		
        $resource = new Asset();
        
        // set conditionals to test rule
        
        $resource->kind()->associate(Kind::find(14));
        $resource->save();
        
        // relate asset to application
           
  		$app->assets()->save($resource);
          
          // run validation on asset
          
  		ValidationEngine::validateResource($app, 'assets', $resource->id);
      
  		return $this->vResult($app);
    
    }
    
    ///////////////////////////////////////////////////////////////
    
    // Business Tests 
    
    ///////////////////////////////////////////////////////////////
    
    protected function testBusinessKind51($app) {
	    
		// create asset
		
        $resource = new Business();
        
        // set conditionals to test rule
        
        $resource->kind()->associate(Kind::find(51));
        $resource->save();
        
        // relate asset to application
           
  		$app->businesses()->save($resource);
          
        // run validation on asset
          
  		ValidationEngine::validateResource($app, 'businesses', $resource->id);
      
  		return $this->vResult($app);
    
    }
    
    ///////////////////////////////////////////////////////////////
    
    // Other Tests 
    
    ///////////////////////////////////////////////////////////////
    
    // test1 is just a mixed bag of checks (was initial test)
    
    protected function test1($app) {
	    
		// create asset
		
        $asset = new Asset();
        $asset->asset_description = "My Test Asset A";
        $asset->kind()->associate(Kind::find(19));
        $asset->save();
        
        // create liabilities
        
        $liab1 = new Liability();
        $liab1->kind()->associate(Kind::find(127));
        
        $liab2 = new Liability();
        //$liab2->kind()->associate(Kind::find(128));
        
        $liab3 = new Liability();
        //$liab3->kind()->associate(Kind::find(127));
        
        // relate asset to liabilities
        
        $asset->liabilities()->save($liab1);
        $asset->liabilities()->save($liab2);
        $asset->liabilities()->save($liab3);
        
        // relate liabilities to application
        
        $app->liabilities()->save($liab1);
        $app->liabilities()->save($liab2);
        $app->liabilities()->save($liab3);
        
        // relate asset to application
           
		$app->assets()->save($asset);
        
        // run validation on asset
        
		ValidationEngine::validateResource($app, 'assets', $asset->id);
		
		ValidationEngine::validateResource($app, 'liabilities', $liab1->id);
    }
    
    /* 
	*
	* short cuts for validations
	*
	*/
    
    protected function vResult($app) {
	    
	  if(!empty($this->vErrors($app)->first())) {
        
        return $this->vErrors($app)->first()->toArray();
        
      } else {
        
        if(!empty($this->vPassed($app)->first()))
        
          return $this->vPassed($app)->first()->toArray();
          
        if(!empty($this->vFailed($app)->first()))
        
          return $this->vFailed($app)->first()->toArray();
      
      }
    }
    
    protected function vPassed($app) {
	    
		return $app->validations()->where('status', '=', ValidationEngine::status200())->where('passed', 1);
    }
    
    protected function vFailed($app) {
	    
		return $app->validations()->where('status', '=', ValidationEngine::status200())->where('passed', 0);
    }
    
    protected function vErrors($app) {
	    
		return $app->validations()->where('status', '!=', ValidationEngine::status200());
    }

}
