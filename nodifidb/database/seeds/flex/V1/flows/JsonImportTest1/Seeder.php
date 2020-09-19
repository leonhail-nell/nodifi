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
use App\Models\Flex\Space;

class Seeder extends BaseSeeder {
	
	CONST DATA_PATH_WINDOWS = 'Database\Seeds\Flex\V1\Flows\JsonImportTest1\Json';
	CONST DATA_PATH_LINUX 	= 'database/seeds/flex/V1/flows/JsonImportTest1/json';
	
	protected $settings = [
							'flows' => [
								[
								'slug' => 'json-import-test',
								'description' => "Test import from json flow",
								'controller' => null,
								'config' => 'json-import-test.json',
								],
/*
								[
								'slug' => 'paul-test',
								'description' => "Test import from Paul's my-flow-app-59 test flow",
								'controller' => null,
								'config' => 'paul-test.json',
								],
*/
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
	    
	    // flow.steps
	    	
		$stepIndex = 1;		
		
	    foreach($data['config']['flow']['steps'] as $stepData) {
		    
	    	$step = new Step([
	    					'name' 	=> $stepData['name'],
	    					'index' => $stepIndex++,
							]);
			$step->flow()->associate($flow);
		    $step->save();

			    // flow.steps.layout
			    
				$layout = Layout::where('name', $stepData['layout']['name'])->firstOr(function () use ($data, $stepData) {
				    $this->errorNotFoundInData("Layout", $data, $stepData['layout']['name']);
				});
				$layout->steps()->save($step);
				$layout->save();
						    	
		    		// flow.steps.layout.spaces
		    		
		    		foreach($stepData['layout']['spaces'] as $spaceData) {
		    		
		    			$space = Space::where('name', $spaceData['name'])->firstOr(function () use ($data, $spaceData) {
						    $this->errorNotFoundInData("Space", $data, $spaceData['name']);
						});
		    			
						// flow.steps.layout.spaces.blocks
		    			
		    			$blockIndex = 1;
		    			
						foreach($spaceData['blocks'] as $blockData) {
							
							$block = new Block(['order' => $blockIndex++]);
							$block->step()->associate($step);
							$block->space()->associate($space);
							$block->save();
							
								// flow.steps.layout.spaces.blocks.component
								
								$component = Component::where('name', $blockData['component']['name'])->firstOr(function () use ($data, $blockData) {
								    $this->errorNotFoundInData("Component", $data, $blockData['component']['name']);
								});
								$component->blocks()->save($block);
								$component->save();
								
								// flow.steps.layout.spaces.blocks.subscriptions
								
								foreach($blockData['subscriptions'] as $subscriptionName) {
									
									$subscription = Subscription::where('name', $subscriptionName)->first();
									
									// IMPORTANT: do not use save(). The syncWithoutDetaching() method prevents duplicate pairings in the pivot table
									
									$subscription->blocks()->syncWithoutDetaching($block->id); 
									$subscription->save();
									
								}
								
								// flow.steps.layout.spaces.blocks.settings
								
								foreach($blockData['settings'] as $setting) {
									
									$setting = new Setting([
															'name' 		=> $setting['name'],
															'value' 	=> $setting['value'],
															'context'	=> $setting['context'],
															]);
									
									$setting->block()->associate($block); 
									$setting->save();
									
								}
						}
						
		    		}
						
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
    
    protected function errorNotFoundInData($type, $data, $name) {
	    dd("Error: $type with name '$name' not found in database.", json_encode($data, JSON_PRETTY_PRINT));
    }
    
}