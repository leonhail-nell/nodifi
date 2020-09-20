<?php

namespace Database\Seeds\Flex\V1\Flows\JsonImportTest1;

use Illuminate\Database\Seeder as BaseSeeder;
use Illuminate\Support\Facades\Log;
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
								'description' => "Test import from json flow.",
								'config' => 'test/json-import-test.json',
								],
								[
								'slug' => 'paul-test-1',
								'description' => "Test import from Paul's my-flow-app-59 test flow.",
								'config' => 'test/paul-test-1.json',
								],
								[
								'slug' => 'paul-test-2',
								'description' => "Test import from Paul's my-flow-app-59 test flow. Steps re-arranged.",
								'config' => 'test/paul-test-2.json',
								],
								[
								'slug' => 'paul-test-3',
								'description' => "Test import from Paul's my-flow-app-59 test flow. Steps and layouts changed.",
								'config' => 'test/paul-test-3.json',
								],
								[
								'slug' => 'b2b-consumer-asset',
								'description' => "B2B full application for consumer asset loans.",
								'config' => 'b2b/b2b-consumer-asset.json',
								],
								[
								'slug' => 'b2b-consumer-personal',
								'description' => "B2B full application for consumer personal loans.",
								'config' => 'b2b/b2b-consumer-personal.json',
								],
/*
								[
								'slug' => 'b2b-commercial-asset',
								'description' => "B2B full application for commercial asset loans.",
								'config' => 'b2b/b2b-commercial-asset.json',
								],
								[
								'slug' => 'b2b-commercial-funding',
								'description' => "B2B full application for commercial business funding loans.",
								'config' => 'b2b/b2b-commercial-funding.json',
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
				    $this->errorLayoutNotFoundInData($stepData['layout']['name'], $data);
				});
				$layout->steps()->save($step);
				$layout->save();
						    	
		    		// flow.steps.layout.spaces
		    		
		    		foreach($stepData['layout']['spaces'] as $spaceData) {
		    		
		    			$space = Space::where('name', $spaceData['name'])->firstOr(function () use ($data, $spaceData) {
						    $this->errorSpaceNotFoundInData($spaceData['name'], $data);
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
								    $this->errorComponentNotFoundInData($blockData['component']['name'], $data);
								});
								$component->blocks()->save($block);
								$component->save();
								
								// flow.steps.layout.spaces.blocks.subscriptions
								
								if (isset($blockData['subscriptions'])) {
									
									foreach($blockData['subscriptions'] as $subscriptionName) {
										
										$subscription = Subscription::where('name', $subscriptionName)->first();
										
										// IMPORTANT: do not use save(). The syncWithoutDetaching() method prevents duplicate pairings in the pivot table
										
										$subscription->blocks()->syncWithoutDetaching($block->id); 
										$subscription->save();
										
									}
								
								}
								
								// flow.steps.layout.spaces.blocks.settings
								
								if (isset($blockData['settings'])) {
								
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
    
    /*
    *
    * error functions
    *
    */
    
    protected function errorLayoutNotFoundInData($name, $data) {
	    $this->errorRecordNotFoundInData('Layout', $name, $data);
    }
    
    protected function errorSpaceNotFoundInData($name, $data) {
	    $this->errorRecordNotFoundInData('Space', $name, $data);
    }
    
    protected function errorComponentNotFoundInData($name, $data) {
	    $this->errorRecordNotFoundInData('Component', $name, $data);
    }
    
    protected function errorRecordNotFoundInData($record, $name, $data) {
	    dd("Error: $record with name '$name' not found in database.", json_encode($data, JSON_PRETTY_PRINT));
    }
    
}