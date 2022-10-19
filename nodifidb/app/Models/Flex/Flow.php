<?php

namespace App\Models\Flex;
use Log;

class Flow extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}flows';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['slug', 'description', 'controller', 'config'];

    protected $casts = [
        'id'             => 'integer',
        'slug'           => 'string',
        'description'    => 'string',
        'controller'     => 'string',
        'config'         => 'object',
        'parent_flow_id' => 'integer',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    protected const FOREIGN_KEY_NAME = 'flow_id';

    /**
     * The name of the button pressed distinguishable to the user.
     *
     * @var string
     */
    public $source_name;

    const SOURCE_NAMES = [
        'request-a-call',
        'apply-now',
    ];

    public static function foreignKeyName()
    {
        return Flow::FOREIGN_KEY_NAME;
    }

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'steps'        => null,
            'statuses'     => null,
            'stepStatuses' => 'step-statuses',
            'eventLogs'    => 'event-logs',
        ];
    }

    public function steps()
    {
        return $this->hasMany("$this->modelPath\Step");
    }

    public function statuses()
    {
        return $this->hasMany("$this->modelPath\FlowStatus");
    }

    public function stepStatuses()
    {
        return $this->hasManyThrough("$this->modelPath\StepStatus", "$this->modelPath\Step");
    }

    public function validationRules()
    {
        return $this->belongsToMany('\App\Models\Application\ValidationRule', 'flx1_flow_validation_rule');
    }

    public function fields()
    {
        return $this->belongsToMany('\App\Models\Application\Field', 'field_flx1_flow');
    }

    public function eventLogs()
    {
        return $this->hasMany('\App\Models\Application\EventLog');
    }

    public function redirect()
    {
        return $this->hasOne("$this->modelPath\Redirect");
    }

    public function tags()
    {
        $customTable = "{$this->prefix()}flow_{$this->prefix()}tag";

        return $this->belongsToMany("$this->modelPath\Tag", $customTable);
    }

    public static function configuration($id = null)
    {

        Log::debug('Flow::configuration - start...', ['flow_id' => $id]);

        $config = [];
        $flows = ($id) ? [Flow::find($id)] : Flow::all();
    
        foreach ($flows as $flow) {
            $tags = $flow->tags()->get();

            foreach ($tags as $tag) {
                $config['flow']['tags'][] = $tag->name;
            }

           // parent flow 
           $parentFlow = Flow::find($flow->parent_flow_id);
            if(!empty($parentFlow)) {
                $config['flow']['parent-flow'] = [
                    'id'   => $parentFlow->id,
                    'slug' => $parentFlow->slug
                ];
            }

            $redirect = $flow->redirect()->first();

            $config['flow']['redirect'] = [
                'on-complete-flow' => $redirect->on_complete_flow ?? null,
                'on-request-completed-flow'   => $redirect->on_request_completed_flow ?? null,
            ];

            // if the on_event_flow has value it means this is the new implementation
            // so we jus overwrite the values of redirects
            if (!empty( $redirect->on_event_flow)) {
                $config['flow']['redirect'] = $redirect->on_event_flow;
            }
    

            $steps = $flow->steps()->orderBy('index')->get();

            foreach ($steps as $step) {
                $layout = $step->layout()->first();
                $step_config = [
                    'id' => $step->id,
                    'name' => $step->name,
                    'css-class' => $step->css_class,
                    'icon' => $step->icon,
                    'can-bypass' => $step->can_bypass,
                    'layout' => [
                        'name' => $layout->name,
                        'spaces' => [],
                    ],
                ];

                // echo $step->name . "<<<<<<<<<<<<<< \n";

                // steps.listeners
                if (count($step->listeners()->get()) > 0) {
                    $stepListeners = $step->listeners()->get();
                    $step_config['listeners'] = [];
                    foreach($stepListeners as $stepListener) {
                        $listenerConfig =  SELF::constructListenerConfig($step, $stepListener->id);
                        $step_config['listeners'][] = $listenerConfig;
                    }
                }

                $states = $step->states()->get();

                foreach ($states as $state) {
                    $stateTypes = $state->stateType()->get();
                    $methods = $state->methods()->get();
                    foreach($stateTypes as $stateType) {
                        $step_config['states'][] = SELF::constructStateMethods($methods, $stateType->name);
                    }
                }

                $spaces = $layout->spaces()->get();

                foreach ($spaces as $space) {
                    $space_config = [
                        'name' => $space->name,
                        'blocks' => [],
                    ];

                    $blocks = $space->blocks()->where('step_id', $step->id)->orderBy('order')->get();


                    foreach ($blocks as $block) {
                        
                        $block_config = [
                            'id' => $block->id,
                            'component' => [
                                'name' => $block->component()->first()->name,
                            ],
                            'subscriptions' => [],
                            'settings' => [],
                        ];

                        $subscriptions = $block->subscriptions()->get();
                        foreach ($subscriptions as $subscription) {
                            $block_config['subscriptions'][] = $subscription->name;
                        }


                        $blockListeners = $block->listeners()->get();
                        foreach($blockListeners as $blockListener) {
                            $listenerConfig =  SELF::constructListenerConfig($block, $blockListener->id);
                            $block_config['listeners'][] = $listenerConfig;
                        }

                        $settings = $block->settings()->get();

                        foreach ($settings as $setting) {
                            // default value
                            $settingValue =  $setting->value;

                            // lets check the value for listeners then overwrite
                            $values = json_decode($settingValue, true);
                            $settingConfig = [];
                            if(is_array($values) && count($values) > 0) {
                                
                                foreach($values as $key => $value) {

                                    // if $key is integer meaning its an array of json objects but if not its  a direct json object
                                    // if its an direct object lets just skip this loop and use the values as is
                                    // in old config values is either string or a json object 
                                    // but in the new implementation its either string or array of json object

                                    if (!is_int($key)) {
                                        $settingConfig = $values;
                                        break;
                                    }

                                    if (!empty($value['listeners']) && intval($value['listeners']) > 0) {
                                        $listenerConfig = SELF::constructListenerConfig($setting, $value['listeners']);
                                        $value['listeners'] = $listenerConfig;
                                    }
                                    $settingConfig[] = $value;
                                }
                                $settingValue = $settingConfig;
                            }

                            $settingConfig = [
                                'name'    => $setting->name,
                                'value'   => $settingValue,
                                'context' => $setting->context,
                            ];

                            $block_config['settings'][] = $settingConfig;
                        }

                        $space_config['blocks'][] = $block_config;
                    }

                    $step_config['layout']['spaces'][] = $space_config;
                }

                $config['flow']['steps'][] = $step_config;
            }
        }

        return json_encode($config);
    }

    private static function constructStateMethods($methods, $stateTypeName) 
    {
        $result = [];

        foreach ($methods as $method) {
            $methodType = $method->methodType()->first();
            $result[$stateTypeName]['methods'][] = [
                'side' => $methodType->side,
                'name' => $methodType->name,
                'arguments' => $method->arguments,
            ];
        }

        return $result;
    }


    /**
     * This will return constructed listener config
     */
    private static function constructListenerConfig($listenerable, $listenerId)
    {

        $listenersConfig = [];
        $listeners = is_array($listenerId) ? $listenerable->listeners()->whereIn('id', $listenerId)->get() :  $listenerable->listeners()->where('id', $listenerId)->get();

        foreach($listeners as $listener) {

            $event = $listener->event()->first();
            $config['event']= [
                'id'   => $event->id,
                'name' => $event->name
            ];

            $method = $listener->method()->where('id', $listener->method_id)->first();
            $methodType = $method->methodType()->first();

            $config['method'] = [
                'side'      => $methodType->side,
                'name'      => $methodType->name,
                'arguments' => $method->arguments
            ];

            $listenersConfig[] = $config;

            // since steps properly seeded in listeners
            if (!is_array($listenerId))
                $listenersConfig = $config;
        }

       return $listenersConfig;
    }
}
