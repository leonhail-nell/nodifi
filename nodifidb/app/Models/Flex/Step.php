<?php

namespace App\Models\Flex;

class Step extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}steps';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [/* 'flow_id', 'layout_id',  */'index', 'name', 'css_class'];

    protected $casts = [
        'id'                  => 'integer',
        'flow_id'             => 'integer',
        'layout_id'           => 'integer',
        'index'               => 'integer',
        'name'                => 'string',
        'css_class'           => 'string',
        'can_bypass'          => 'integer',
        'created_at'          => 'datetime',
        'updated_at'          => 'datetime',
    ];

    protected const FOREIGN_KEY_NAME = 'step_id';

    public static function foreignKeyName()
    {
        return Step::FOREIGN_KEY_NAME;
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
            'blocks'   => null,
            'flow'     => null,
            'layout'   => null,
            'statuses' => null,
            'states'   => null,
            'listeners' => null,
        ];
    }

    public function blocks()
    {
        return $this->hasMany("$this->modelPath\Block");
    }

    public function flow()
    {
        return $this->belongsTo("$this->modelPath\Flow");
    }

    public function layout()
    {
        return $this->belongsTo("$this->modelPath\Layout");
    }

    public function statuses()
    {
        return $this->hasMany("$this->modelPath\StepStatus");
    }

    public function states()
    {
        return $this->hasMany("$this->modelPath\State");
    }

    public function listeners()
    {
        return $this->morphMany("$this->modelPath\Listener", "listenerable");
    }
    
}
