<?php

/*
 *
 * FlowSeeder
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
 * This seeder seeds flows from json files.
 * The json file paths are defined in BaseData.
 * See BaseData for for further details.
 *
 * WIP - We will be introducing a versioning system so to help manage and reference flows.
 *
 * Read more here: https://positivegroup.atlassian.net/browse/FLEX1-854
 *
 */

use App\Http\Helpers\CommonHelpers;
use App\Http\Helpers\Console;
use App\Http\Helpers\DataHelpers;
use App\Models\Flex\Block;
use App\Models\Flex\Component;
use App\Models\Flex\Flow;
use App\Models\Flex\Layout;
use App\Models\Flex\MethodType;
use App\Models\Flex\Setting;
use App\Models\Flex\Space;
use App\Models\Flex\StateType;
use App\Models\Flex\Step;
use App\Models\Flex\Subscription;
use App\Models\Flex\Tag;
use Database\Seeds\Flex\V1\Flows\Bits\BaseData;
use App\Models\Application\Event;
use App\Models\Flex\Listener;
use App\Models\Flex\Method;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class FlowSeeder extends Seeder
{
    const DATA_PATH_WINDOWS = 'Database\Seeds\Flex\V1\Flows\Json';
    const DATA_PATH_LINUX = 'database/seeds/flex/V1/flows/json';

    protected $data;

    public function run()
    {

        Log::debug('FlowSeeder: Start seed.');

        $this->data = BaseData::flows();

        $this->parseConfigJsonFilesToArrays();

        $this->createRecordsForAllFlows();

        // run the next process since all flows are already added
        $this->processFlowsWithParent();

        Log::debug('FlowSeeder: Seed complete.');
    }

    protected function createRecordsForAllFlows()
    {
        foreach ($this->data as $data) {   
            $this->createRecordsForFlow($data);
        }
    }

    protected function processFlowsWithParent() {
        foreach ($this->data as $data) {
            $this->updateFlowParentSlug($data);
        }
    }

    protected function createRecordsForFlow($data)
    {
        Log::debug("FlowSeeder: Creating records for flow with slug '{$data['slug']}'.");

        if (Flow::where('slug', $data['slug'])->first()) {

            // IMPORTANT: ON PRODUCTION, NEVER EDIT/REMOVE EXISTING FLOWS (or their related records). It can result in id referencing misalignment.

            Log::debug("FlowSeeder: Flow with slug '{$data['slug']}' already exists. Proceeding to next flow.");
            return;
        }

        try {

            // flows
            $flow = new Flow([
                            'slug' 			 => $data['slug'],
                            'description' 	 => $data['description']
                            ]);
            $flow->save();

            Log::debug("FlowSeeder: Flow with slug '{$data['slug']}' created (flows.id = '{$flow->id}').");

            // flow.tags

            if (array_key_exists('tags', $data['config']['flow'])) {
                $tags = $data['config']['flow']['tags'];

                foreach ($tags as $tagName) {
                    $flow->tags()->save(Tag::where('name', $tagName)->first());
                }
            }

            // flow.redirect

            if (array_key_exists('redirect', $data['config']['flow'])) {
                // * the properties on the redirect are fields on the redirect resource
                // $redirect = $flow->redirect()->create(DataHelpers::arrayKeysToCase($data['config']['flow']['redirect'], 'snake'));
                // * In the newimplementation value in redirect config will be save as json data in the new field
                $redirect = DataHelpers::arrayKeysToCase($data['config']['flow']['redirect'], 'snake');
                $flow->redirect()->create(['on_event_flow' => $redirect]);
            }

            // flow.steps

            $stepIndex = 1;

                foreach ($data['config']['flow']['steps'] as $stepData) {
                    $stepData['icon'] = (isset($stepData['icon'])) ? $stepData['icon'] : null;
                    $stepData['can-bypass'] = (isset($stepData['can-bypass'])) ? $stepData['can-bypass'] : null;
                    $stepData['css-class'] = (isset($stepData['css-class'])) ? $stepData['css-class'] : null;

                    $step = new Step([
                                    'name' 			=> $stepData['name'],
                                    'icon' 			=> $stepData['icon'],
                                    'can_bypass' 	=> $stepData['can-bypass'],
                                    'css_class' 	=> $stepData['css-class'],
                                    'index' 		=> $stepIndex++,
                                    ]);
                    $step->flow()->associate($flow);
                    $step->save();


                // flow.steps.listeners
                if (!empty($stepData['listeners'])) {
                    $this->processListenersEventsData($stepData, $flow, $step->id, 'steps', 'listener');
                }
                    
                // flow.steps.states

                if ($states = $stepData['states'] ?? null) {
                    foreach ($states as $stateTypeName => $stateData) {
                        $stateType = StateType::where('name', $stateTypeName)->first();
                        $state = $step->states()->updateOrCreate(
                            ['step_id' => $step->id],
                            ['state_type_id' => $stateType->id]
                        );

                        foreach ($stateData['methods'] as $methodData) {
                            $methodType = MethodType::where(['side' => $methodData['side'], 'name' => $methodData['name']])->first();
                            $method = $state->methods()->updateOrCreate(
                                [
                                    'methodable_type' => 'states',
                                    'methodable_id' => $state->id,
                                ],
                                [
                                    'method_type_id' => $methodType->id,
                                    'arguments' => $methodData['arguments'] ? json_encode($methodData['arguments']) : null,
                                ]
                            );
                        }
                    }
                }

                // flow.steps.layout

                $layout = Layout::where('name', $stepData['layout']['name'])->firstOr(function () use ($data, $stepData) {
                    $message = $this->errorLayoutNotFoundInData($stepData['layout']['name'], $data);
                    throw new \Exception($message);
                });
                $layout->steps()->save($step);
                $layout->save();

                // flow.steps.layout.spaces

                foreach ($stepData['layout']['spaces'] as $spaceData) {
                    $space = Space::where('name', $spaceData['name'])->firstOr(function () use ($data, $spaceData) {
                        $message = $this->errorSpaceNotFoundInData($spaceData['name'], $data);
                        throw new \Exception($message);
                    });

                    // flow.steps.layout.spaces.blocks

                    $blockIndex = 1;

                    foreach ($spaceData['blocks'] as $blockData) {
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
                            foreach ($blockData['subscriptions'] as $subscriptionName) {
                                $subscription = Subscription::where('name', $subscriptionName)->first();

                                // IMPORTANT: do not use save(). The syncWithoutDetaching() method prevents duplicate pairings in the pivot table

                                $subscription->blocks()->syncWithoutDetaching($block->id);
                                $subscription->save();
                            }
                        }

                        // flow.steps.layout.spaces.blocks.listeners
                        if (!empty($blockData['listeners'])) {
                            $this->processListenersEventsData($blockData, $flow, $block->id, 'blocks', 'listener');
                        }
                        // flow.steps.layout.spaces.blocks.settings

                        if (isset($blockData['settings'])) {
                            foreach ($blockData['settings'] as $setting) {

                                Log::debug('FlowSeeder: setting', [$setting]);

                                $setting['value'] = $setting['value'] ?? '';                               
                                $mSetting = new Setting([
                                                'name' 		=> $setting['name'],
                                                'context'	=> $setting['context'] ?? null,
                                                ]);

                                $mSetting->block()->associate($block);
                                $mSetting->save();

                                if ($setting['name'] == 'subComponents') {
                                    // only 'subComponent' settings may have event listeners
                                    // if they do have listeners, they go through specific processing 
                                    // to create records for the listeners data
                                    $setting['value'] = $this->procesSettingsWithListeners($setting['value'], $flow, $mSetting->id);
                                }

                                $mSetting->value = $setting['value'];

                                $mSetting->save();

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

    /**
     * This will check if value have event config 
     * and reconstruct the value as needed
     */
    private function procesSettingsWithListeners($settingValue, $flow, $settingId) {

        if (!is_array($settingValue))
            return $settingValue;
        
        $valueConfig = [];
        foreach($settingValue as $value) {
            // one property tha has event listener it should be array of data
            if (empty($value['listeners']) || !is_array($value['listeners'])) {
                $valueConfig[] = $value;
                continue;
            }

            $tmpConfig = [
                'name'  => $value['name'],
                'label' => $value['label'] ??  null,
                'icon'  => $value['icon'] ?? null,
            ];

            if (!empty($value['listeners'])) {
                $ids = $this->processListenersEventsData($value, $flow, $settingId, 'settings', 'event');
                $tmpConfig['listeners'] = $ids;
            }
           $valueConfig[] = $tmpConfig;
        }
        return $valueConfig;
    }

    /**
     * This will process the listenrs data under
     * steps attribute
     */
    private function processListenersEventsData($data, $flow, $listnerableId, $listenerableType, $configType = 'listener') {
        
        $listenerIds = [];
        try {
            // we are expecting array of object
            if (!is_array($data['listeners']) || count($data['listeners']) < 1) {
                return;
            }

            foreach($data['listeners'] as $listenerData) {
                // we expect listener have always name if none send error
                $eventName = $listenerData['event']['name'] ?? '';

                if (empty($eventName))
                throw new \Exception("FlowSeeder: {$listenerableType}.listeners.event.name = '{$eventName}' is not seeded cant find event name.");

                $event  = Event::where(['name' => $eventName ])->first();
                
                if (empty($event)) 
                    throw new \Exception("FlowSeeder: {$listenerableType}.listeners.event.name = '{$event}' is not seeded no record in event.");

                // listeners.method
                $methodSide = $listenerData['method']['side'] ?? '';
                $methodName = $listenerData['method']['name'] ?? '';
                $methodArgs = $listenerData['method']['arguments'] ?? '';
                $methodType = MethodType::where(['side' => $methodSide, 'name' => $methodName])->first();
                
                if (empty($methodType)) 
                    throw new \Exception("FlowSeeder: {$listenerableType}.listeners.event.method = '{$methodName}' is not seeded.");
                    
                // for now, every event is unique and cant have duplicate
                $listener = new Listener([
                    'listenerable_type' => $listenerableType,
                    'listenerable_id'   => $listnerableId,
                    'event_id'          => $event->id
                ]);
                $listener->save();

                $method = $listener->method()->create([
                    'methodable_type' => 'listeners',
                    'methodable_id'   => $listener->id,
                    'method_type_id'  => $methodType->id,
                    'arguments'       =>  $methodArgs,
                ]);

                $listener->method_id = $method->id;
                $listener->save();
                $listenerIds[] = $listener->id;
            }


        } catch (Throwable $error) {
            $this->handleError($flow, $error);
        }

        return  $listenerIds;
    }

    /**
     * This process will update the flow if there are
     * parent slug dependencies for a certain flow
     */
    private function updateFlowParentSlug($data) {
         // lets check if there is a parent flow id
         $parentFlowId = null;
         $configParentFlow = $data['config']['flow']['parent-flow'] ?? null;
         
         if (!empty($configParentFlow['slug'])) {
             $pFlow = Flow::where('slug', $configParentFlow['slug'])->first();
             if (empty($pFlow)) {
                 Log::debug("FlowSeeder: Flow with slug '{$data['slug']}' has parent flow '{$configParentFlow['slug']}' that is not yet created.");
                 return;
             }
             
             $parentFlowId = $pFlow->id;
         }

         if (!empty($parentFlowId)) {
            $flow = Flow::where('slug', $data['slug'])->first();
            
            if (empty($flow)) {
                Log::debug("FlowSeeder: Flow '{$data['slug']}'  is not found. Unable to update parent flow '{$configParentFlow['slug']}.");
                return;
            }

            $flow->parent_flow_id =  $parentFlowId;
            $flow->save();
         }
    }

    protected function parseConfigJsonFilesToArrays()
    {
        $path = CommonHelpers::isWindows() ? SELF::DATA_PATH_WINDOWS : SELF::DATA_PATH_LINUX;

        $fullPath = base_path().'/'.$path; // absolute path is important so we can run this from processes initated from the browser

        $configs = [];

        foreach ($this->data as &$flow) {
            $jsonContents = file_get_contents($fullPath.'/'.$flow['config']);

            $flow['config'] = json_decode($jsonContents, true);
        }
    }

    /*
     *
     * error functions
     *
     */

    protected function errorLayoutNotFoundInData($name, $data)
    {
        return $this->errorRecordNotFoundInData('Layout', $name, $data);
    }

    protected function errorSpaceNotFoundInData($name, $data)
    {
        return $this->errorRecordNotFoundInData('Space', $name, $data);
    }

    protected function errorComponentNotFoundInData($name, $data)
    {
        return $this->errorRecordNotFoundInData('Component', $name, $data);
    }

    protected function errorRecordNotFoundInData($record, $name, $data)
    {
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

    protected function handleError($flow, $error)
    {
        $flowId = $flow->id;
        $flowSlug = $flow->slug;

        $flow->delete();

        $cleanUpMessage = "FlowSeeder: An error occurred while running FlowSeeder. The attempted flows record creation (id: '{$flowId}', slug: '{$flowSlug}') and all of its supporting records, have been cleaned up (deleted from the database). Note: The auto increment for the affected tables will shift from the initial creation of the now removed records. See details of the error below.";

        Log::debug($cleanUpMessage);

        report($error); // writes error to log

        if (App::runningInConsole()) {
            Console::alert($cleanUpMessage);
            Console::log($error->getMessage());
        } else {
            echo $cleanUpMessage;

            dd($error);
        }
    }
}
