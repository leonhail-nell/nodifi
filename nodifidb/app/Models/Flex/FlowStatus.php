<?php

namespace App\Models\Flex;

use App\Traits\PatchesJsonAttribute;

class FlowStatus extends FlexModel
{
    use PatchesJsonAttribute;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}flow_statuses';

    protected $fillable = [
        'entity_id',
        'entity_type',
        'current_step',
        'completed',
        'data',
    ];

    protected $casts = [
        'id'                       => 'integer',
        'application_id'           => 'integer',
        'flow_id'                  => 'integer',
        'entity_id'                => 'integer',
        'entity_type'              => 'string',
        'current_step'             => 'integer',
        'highest_step'             => 'integer',
        'completed'                => 'integer',
        'data'                     => 'array',
        'created_at'               => 'datetime',
        'updated_at'               => 'datetime',
    ];

    public static $excludeFromSchemaAttributes = [
        'entity_type',
    ];

    protected const FOREIGN_KEY_NAME = 'flow_status_id';

    public static function foreignKeyName()
    {
        return FlowStatus::FOREIGN_KEY_NAME;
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
            'application'  => null,
            'flow'         => null,
            'stepStatuses' => 'step-statuses',
            'entity'       => null
        ];
    }

    public function application()
    {
        return $this->belongsTo("App\Models\Application\Application");
    }

    public function flow()
    {
        return $this->belongsTo("$this->modelPath\Flow");
    }

    public function eventLogs()
    {
        return $this->hasMany('\App\Models\Application\EventLog');
    }

    public function stepStatuses()
    {
        return $this->hasMany("$this->modelPath\StepStatus");
    }

    public function entity()
    {
        return $this->morphTo('entity');
    }

    public static function createdEvent()
    {
        return 'flows.started';
    }

    public static function completedEvent()
    {
        return 'flows.completed';
    }    
    public function setDataAttribute($value)
    {
        $this->attributes['data'] = $this->patchField('data', $value);
    }
}
