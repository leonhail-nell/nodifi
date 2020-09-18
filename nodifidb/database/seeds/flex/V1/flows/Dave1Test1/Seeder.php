<?php

namespace Database\Seeds\Flex\V1\Flows\Dave1Test1;

use Database\Seeds\Flex\V1\Flows\Dave1Test1\Bits\BaseData;

use Illuminate\Database\Seeder as BaseSeeder;
use App\Http\Helpers\Console;
use App\Models\Flex\Flow;
use App\Models\Flex\Step;
use App\Models\Flex\Block;
use App\Models\Flex\Setting;

class Seeder extends BaseSeeder {
	
	private $flow;
	private $steps;
	
    public function run() {
	    
	    $this->refresh();
	    $this->create();
	    $this->relate();
    }
    
    private function refresh() {
	    
		$data = BaseData::FLOW;
		$flow = Flow::where('slug', $data['slug'])->first();
		
		if ($flow) {
			
			// delete all Steps related to Flow. The Blocks and Settings will also be deleted via cascade on delete
			
			Step::destroy(collect($flow->steps()->pluck('id'))); 
		}

    }
    	
    private function create() {
	    
        $this->createFlow();
        $this->createSteps();
        $this->createBlocks();
        // this->createSettings();
    }
    
    	
    private function relate() {
	    
        $this->relateSteps();
        $this->relateBlocks();
        $this->relateSettings();
    }
	
	// create
	
    private function createFlow() {
		
		$data = BaseData::FLOW;
		$flow = Flow::where('slug', $data['slug'])->first();
		
        if ( ! $flow ) {
	        
           	$flow = new Flow($data);
           	$flow->save();
			
		}
		
		$this->flow = $flow;
    }

    private function createSteps() {
    	
		$data = BaseData::STEPS;
        
        for( $i=0; $i<count($data); $i++ ) {
	        
           	$step = new Step($data[$i]);
           	$step->save();
           	
           	$this->steps[] = $step;
        }
    }

    private function createBlocks() {
    
    }

    private function createSettings() {
    
    }
    
    // relate

    private function relateSteps() {
		
        for( $i=0; $i<count($this->steps); $i++ ) {
	        
	    	$this->flow->steps()->save($this->steps[$i]);
	    	
	   	}
     
    }

    private function relateBlocks() {
    
    }

    private function relateSettings() {
    
    }
    
    
}