<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StepStatus extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}step_statuses';

    protected $fillable = [
        'value',
    ];

    protected $casts = [
        'id'                       => 'integer',
        'flow_status_id'           => 'integer',
        'step_id'                  => 'integer',
        'value'                    => 'string',
        'included'                 => 'integer',
        'enabled'                  => 'integer',
        'created_at'               => 'datetime',
        'updated_at'               => 'datetime',
    ];

    // default values
    protected $attributes = [
        'included' => 1,
        'enabled'  => 1,
    ];

    protected const FOREIGN_KEY_NAME = 'step_status_id';

    public static function foreignKeyName()
    {
        return StepStatus::FOREIGN_KEY_NAME;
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
            'flowStatus'  => 'flow-status',
            'step'        => null,
            // 'flow'        => null,
            // 'application' => null,
        ];
    }

    public function flowStatus()
    {
        return $this->belongsTo("$this->modelPath\FlowStatus");
    }

    public function step()
    {
        return $this->belongsTo("$this->modelPath\Step");
    }

    // ! NOTE: Custom relationship function doesn't work with Laravel JSON API Package.

    // public function flow()
    // {
    //     $flowStatus = $this->flowStatus()->first();
    //     if (isset($flowStatus)) {
    //         // Laravel currently has no way for the child relationship to use a middle table
    //         // to get a record from parent table. i.e. hasManyThrough
    //         // This is an alternative approach
    //         return $flowStatus->flow();
    //     }

    //     // return an empty relationship
    //     return new BelongsTo($this->newQuery(), $this, '', '', '');
    // }

    // public function application()
    // {
    //     $flowStatus = $this->flowStatus()->first();
    //     if (isset($flowStatus)) {
    //         // Laravel currently has no way for the child relationship to use a middle table
    //         // to get a record from parent table. i.e. hasManyThrough
    //         // This is an alternative approach
    //         return $flowStatus->application();
    //     }

    //     // return an empty relationship
    //     return new BelongsTo($this->newQuery(), $this, '', '', '');
    // }
}
