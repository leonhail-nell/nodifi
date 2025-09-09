<?php

namespace App\Models\Flex;

use App\Models\Application\EventLog;
use App\Models\Application\Field;
use App\Models\Application\ValidationRule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Flow extends Model
{
    use HasFactory;

    const SOURCE_NAMES = [
        'request-a-call',
        'apply-now',
    ];

    protected const FOREIGN_KEY_NAME = 'flow_id';

    /**
     * The name of the button pressed distinguishable to the user.
     *
     * @var string
     */
    public $source_name;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'flx1_flows';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'description',
        'controller',
        'config',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'integer',
        'slug' => 'string',
        'description' => 'string',
        'controller' => 'string',
        'config' => 'array',
        'parent_flow_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Flow::FOREIGN_KEY_NAME;
    }

    public static function configuration($id = null): array
    {
        $config = [];
        $flows = Flow::query()
            ->with([
                'tags',
                'parentFlow',
                'redirect',
                'steps' => fn ($query) => $query->with([
                    'layout' => fn ($query) => $query->with([
                        'spaces' => fn ($query) => $query->with([
                            'blocks' => fn ($query) => $query->with([
                                'component',
                                'subscriptions',
                                'listeners',
                                'settings',
                            ])->orderBy('order'),
                        ]),
                    ]),
                    'listeners',
                    'states' => fn ($query) => $query->with([
                        'stateType',
                        'methods',
                    ]),
                ])->orderBy('index'),
            ])
            ->when(! blank($id), fn ($query) => $query->where('id', $id))
            ->get();

        foreach ($flows->filter() as $flow) {
            foreach ($flow->tags as $tag) {
                $config['flow']['tags'][] = $tag->name;
            }

            // parent flow
            if (! empty($flow->parentFlow)) {
                $config['flow']['parent-flow'] = [
                    'id' => $flow->parentFlow->id ?? null,
                    'slug' => $flow->parentFlow->slug ?? null,
                ];
            }

            $config['flow']['redirect'] = [
                'on-complete-flow' => $flow->redirect->on_complete_flow ?? null,
                'on-request-completed-flow' => $flow->redirect->on_request_completed_flow ?? null,
            ];

            // if the on_event_flow has value it means this is the new implementation
            // so we jus overwrite the values of redirects
            if (! empty($flow->redirect->on_event_flow)) {
                $config['flow']['redirect'] = $flow->redirect->on_event_flow;
            }

            foreach ($flow->steps as $step) {
                $step_config = [
                    'id' => $step->id,
                    'name' => $step->name,
                    'css-class' => $step->css_class,
                    'icon' => $step->icon,
                    'can-bypass' => $step->can_bypass,
                    'layout' => [
                        'name' => $step->layout->name ?? null,
                        'spaces' => [],
                    ],
                ];

                // steps.listeners
                if ($step->listeners->isNotEmpty()) {
                    $step_config['listeners'] = [];

                    foreach ($step->listeners as $stepListener) {
                        $listenerConfig = self::constructListenerConfig($step, $stepListener->id);
                        $step_config['listeners'][] = $listenerConfig;
                    }
                }

                foreach ($step->states as $state) {
                    $step_config['states'][$state->stateType->name] = self::constructStateMethods($state->methods);
                }

                foreach ($step->layout->spaces ?? [] as $space) {
                    $space_config = [
                        'name' => $space->name,
                        'blocks' => [],
                    ];

                    foreach ($space->blocks->where('step_id', $step->id) as $block) {
                        $block_config = [
                            'id' => $block->id,
                            'component' => [
                                'name' => $block->component->name ?? null,
                            ],
                            'subscriptions' => [],
                            'settings' => [],
                        ];

                        foreach ($block->subscriptions as $subscription) {
                            $block_config['subscriptions'][] = $subscription->name;
                        }

                        foreach ($block->listeners as $blockListener) {
                            $listenerConfig = self::constructListenerConfig($block, $blockListener->id);
                            $block_config['listeners'][] = $listenerConfig;
                        }

                        foreach ($block->settings as $setting) {
                            // default value
                            $settingValue = $setting->value ?: '';

                            // lets check the value for listeners then overwrite
                            $values = json_decode($settingValue, true);
                            $settingConfig = [];

                            if (is_array($values) && count($values) > 0) {
                                foreach ($values as $key => $value) {
                                    // if $key is integer meaning its an array of json objects but if not its  a direct json object
                                    // if its an direct object lets just skip this loop and use the values as is
                                    // in old config values is either string or a json object
                                    // but in the new implementation its either string or array of json object

                                    if (! is_int($key)) {
                                        $settingConfig = $values;

                                        break;
                                    }

                                    if (! empty($value['listeners']) && (int) ($value['listeners']) > 0) {
                                        $listenerConfig = self::constructListenerConfig($setting, $value['listeners']);
                                        $value['listeners'] = $listenerConfig;
                                    }
                                    $settingConfig[] = $value;
                                }
                                $settingValue = $settingConfig;
                            }

                            $settingConfig = [
                                'name' => $setting->name,
                                'value' => $settingValue,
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

        return $config;
    }

    private static function constructStateMethods($methods)
    {
        $result = [];

        foreach ($methods as $method) {
            $methodType = $method->methodType()->first();
            $result['methods'][] = [
                'side' => $methodType->side,
                'name' => $methodType->name,
                'arguments' => $method->arguments,
            ];
        }

        return $result;
    }

    /**
     * This will return constructed listener config.
     */
    private static function constructListenerConfig($listenerable, $listenerId)
    {
        $listenersConfig = [];
        $listeners = is_array($listenerId) ? $listenerable->listeners()->whereIn('id', $listenerId)->get() : $listenerable->listeners()->where('id', $listenerId)->get();

        foreach ($listeners as $listener) {
            $event = $listener->event()->first();
            $config['event'] = [
                'id' => $event->id,
                'name' => $event->name,
            ];

            $method = $listener->method()->where('id', $listener->method_id)->first();
            $methodType = $method->methodType()->first();

            $config['method'] = [
                'side' => $methodType->side,
                'name' => $methodType->name,
                'arguments' => $method->arguments,
            ];

            $listenersConfig[] = $config;

            // since steps properly seeded in listeners
            if (! is_array($listenerId)) {
                $listenersConfig = $config;
            }
        }

        return $listenersConfig;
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
            'steps' => null,
            'statuses' => null,
            'stepStatuses' => 'step-statuses',
            'eventLogs' => 'event-logs',
        ];
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Flex\Flow, $this>
     */
    public function parentFlow(): BelongsTo
    {
        return $this->belongsTo(Flow::class, 'parent_flow_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Flex\Step, $this>
     */
    public function steps(): HasMany
    {
        return $this->hasMany(Step::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Flex\FlowStatus, $this>
     */
    public function statuses(): HasMany
    {
        return $this->hasMany(FlowStatus::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasManyThrough<\App\Models\Flex\StepStatus, \App\Models\Flex\Step, $this>
     */
    public function stepStatuses(): HasManyThrough
    {
        return $this->hasManyThrough(StepStatus::class, Step::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\ValidationRule, $this>
     */
    public function validationRules(): BelongsToMany
    {
        return $this->belongsToMany(ValidationRule::class, 'flx1_flow_validation_rule');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\Field, $this>
     */
    public function fields(): BelongsToMany
    {
        return $this->belongsToMany(Field::class, 'field_flx1_flow');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\EventLog, $this>
     */
    public function eventLogs(): HasMany
    {
        return $this->hasMany(EventLog::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<\App\Models\Flex\Redirect, $this>
     */
    public function redirect(): HasOne
    {
        return $this->hasOne(Redirect::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Flex\Tag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, vsprintf('%s_%s', [
            'flx1_flow',
            'flx1_tag',
        ]));
    }

    public function hasInviteTag(): bool
    {
        return $this->tags?->contains('name', 'invite');
    }

    public function isB2CFlow(): bool
    {
        return Str::startsWith($this->attributes['slug'], 'b2c-');
    }
}
