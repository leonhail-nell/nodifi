<?php

/*
*
* FlowSeeder
*
* IMPORTANT!
*
* DO NOT edit flows. DO NOT edit existing json data once the flow has been seeded on production. This can break references to existing record ids.
*
* IMPORTANT!
* 
* This seeder is additive. 
* It will not replace any existing records (using flows.slug to check for exisiting). 
* DO NOT change this.
* We will be developing other sources of creation (CMS, AI) that need to create records without this seeder interfering with their records.
* 
* How to work with this seeder:
*
* This seeder seeds from json files declared in $data.
*
* To add a flow 	- create a json file (or duplicate and rename an existing one) then make a new entry in the $data to point to it
* To edit a flow 	- DO NOT EDIT FLOWS. If you want to make an update to an existing flow, duplicate the json file into a new file, then make a new entry in the $data to point to it
* To remove a flow 	- DO NOT REMOVE FLOWS.
* 
* WIP - We will be introducing a versioning system so to help manage and reference flows.
*
* Read more here: https://positivegroup.atlassian.net/browse/FLEX1-854
*
*/

use Illuminate\Database\Seeder;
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

class FlowSeeder extends Seeder
{
	const DATA_PATH_WINDOWS = 'Database\Seeds\Flex\V1\Flows\JsonImportTest1\Json';
	const DATA_PATH_LINUX 	= 'database/seeds/flex/V1/flows/JsonImportTest1/json';
	
	protected $data = [
						'flows' => [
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
						
    public function run()
    {
		Log::debug("FlowSeeder: Start seed.");
	    
        $this->parseConfigJsonFilesToArrays();
        
        $this->createRecordsForAllFlows();
        
		Log::debug("FlowSeeder: Seed complete.");
    }
    
    protected function createRecordsForAllFlows() {
	    
	    foreach($this->data['flows'] as $data) {
	    	
	    	$this->createRecordsForFlow($data);
	    
	    }
    }
    
    protected function createRecordsForFlow($data) {
	    
		Log::debug("FlowSeeder: Creating records for flow with slug '{$data['slug']}'.");
			
	    if (Flow::where('slug', $data['slug'])->first()) {
			
			// IMPORTANT: ON PRODUCTION, NEVER EDIT/REMOVE EXISTING FLOWS (or their related records). It can result in id referencing misalignment.
			
			Log::debug("FlowSeeder: Flow with slug '{$data['slug']}' already exists. Proceeding to next flow.");
			
		} else {
			
			try {
				    
			    // flows
			    
			    $flow = new Flow([
		    					'slug' 			=> $data['slug'],
		    					'description' 	=> $data['description'],
			    				]);
			    $flow->save();
			    
				Log::debug("FlowSeeder: Flow with slug '{$data['slug']}' created (flows.id = '{$flow->id}').");
				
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
							
						    $message = $this->errorLayoutNotFoundInData($stepData['layout']['name'], $data);
						    throw new \Exception($message);
						    
						});
						$layout->steps()->save($step);
						$layout->save();
								    	
				    		// flow.steps.layout.spaces
				    		
				    		foreach($stepData['layout']['spaces'] as $spaceData) {
				    		
				    			$space = Space::where('name', $spaceData['name'])->firstOr(function () use ($data, $spaceData) {
								    $message = $this->errorSpaceNotFoundInData($spaceData['name'], $data);
									throw new \Exception($message);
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
										    $message = $this->errorComponentNotFoundInData($blockData['component']['name'], $data);
											throw new \Exception($message);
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
			    
				Log::debug("FlowSeeder: Records successfully created for flow with slug '{$data['slug']}'");
				
			} catch (Throwable $error) {
				
				$this->handleError($flow, $error);
			}
	    
	    }				
	}
     
    protected function parseConfigJsonFilesToArrays() {
		
		$path = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        $fullPath = base_path()."/".$path; // absolute path is important so we can run this from processes initated from the browser 
	    
	    $configs = [];
	    
	    foreach($this->data['flows'] as &$flow) {
		    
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
	    return $this->errorRecordNotFoundInData('Layout', $name, $data);
    }
    
    protected function errorSpaceNotFoundInData($name, $data) {
	    return $this->errorRecordNotFoundInData('Space', $name, $data);
    }
    
    protected function errorComponentNotFoundInData($name, $data) {
	    return $this->errorRecordNotFoundInData('Component', $name, $data);
    }
    
    protected function errorRecordNotFoundInData($record, $name, $data) {
	    
	    return  "Error: $record with name '$name' not found in database.";
	    
	    //$jsonData = json_encode($data, JSON_PRETTY_PRINT);
	    
	    //dd($message, $jsonData);
	    
    }
	
    /*
    *
    * handleError
    *
    * Called when an error is hit during the seed. 
    * This deletes the flow from the database (which cascade deletes any of the supporting records - steps, blocks etc)
    * Leaving the database in the same state before the seed attempt (other than the auto increments being incremented for the records that were created and now removed)
    * 
    */
    
    protected function handleError($flow, $error) {
	    	
		$flowId = $flow->id;
		$flowSlug = $flow->slug;
		
		$flow->delete(); 
		
		$cleanUpMessage = "FlowSeeder: An error occurred while running FlowSeeder. The attempted flows record creation (id: '{$flowId}', slug: '{$flowSlug}') and all of its supporting records, have been cleaned up (deleted from the database). Note: The auto increment for the affected tables will shift from the initial creation of the now removed records. See details of the error below.";
		
		Log::debug($cleanUpMessage); 
		
		report($error); // writes error to log
			
		if (Console::runningInConsole()) {
			
			Console::alert($cleanUpMessage);
			Console::log($error->getMessage());
			
		} else {
			
			echo $cleanUpMessage;
			
			dd($error);
				
		}
    }
    
}
