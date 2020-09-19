<?php

namespace Database\Seeds\Flex\V1\Flows\JsonImportTest1;

use Illuminate\Database\Seeder as BaseSeeder;
use App\Http\Helpers\Console;
use App\Models\Flex\Flow;
use App\Models\Flex\Step;
use App\Models\Flex\Block;
use App\Models\Flex\Setting;
use App\Models\Flex\Layout;
use App\Models\Flex\Subscription;
use App\Models\Flex\Component;

class Seeder extends BaseSeeder {
	
	CONST DATA_PATH_WINDOWS = 'Database\Seeds\Flex\V1\Flows\JsonImportTest1\Json';
	CONST DATA_PATH_LINUX 	= 'database/seeds/flex/V1/flows/JsonImportTest1/json';
	
	protected $settings = [
							'flows' => [
								[
								'slug' => 'json-import-test-1',
								'description' => 'Test import 1 from json flow',
								'controller' => null,
								'config' => 'data.json',
								],
								[
								'slug' => 'json-import-test-2',
								'description' => 'Test import 2 from json flow',
								'controller' => null,
								'config' => 'data.json',
								],
							]
						];
	
    public function run() {
	    
        $this->parseConfigJsonFilesToArrays();
        
        $this->createRecordsForAllFlows();
    }
    
    protected function createRecordsForAllFlows() {
	    
	    foreach($this->settings['flows'] as $data) {
	    	
	    	$this->createRecordsForFlow($data);
	    
	    }
    }
    
    protected function createRecordsForFlow($data) {
	    
	    // flows
	    
	    $flow = new Flow([
	    					'slug' 			=> $data['slug'],
	    					'description' 	=> $data['description'],
	    				]);
	    $flow->save();
	    
	    // steps
	    	
		$stepIndex = 1;		
		
	    foreach($data['config']['flow']['steps'] as $stepData) {
		    
		    // step
		    
	    	$step = new Step([
	    					'name' 	=> $stepData['name'],
	    					'index' => $stepIndex++,
							]);
			$step->flow()->associate($flow);
		    
			    // step.layout
			    
				$layout = Layout::where('name', $stepData['layout']['name'])->first();
				$step->layout()->associate($layout);
		    	$step->save();
		    	
		    	//
						
	    }
	    
	    				
	}
     
    protected function parseConfigJsonFilesToArrays() {
		
		$path = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        $fullPath = base_path()."/".$path; // absolute path is important so we can run this from processes initated from the browser 
	    
	    $configs = [];
	    
	    foreach($this->settings['flows'] as &$flow) {
		    
		    $jsonContents = file_get_contents($fullPath."/".$flow['config']);
		    
			$flow['config'] = json_decode($jsonContents, true);
		
		}

    }
    
}