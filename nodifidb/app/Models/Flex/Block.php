<?php

namespace App\Models\Flex;

class Block extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}blocks';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [/* 'step_id', 'omponent_id', 'space_id',  */'order'];

    protected $casts = [
        'id'           => 'integer',
        'step_id'      => 'integer',
        'component_id' => 'integer',
        'space_id'     => 'integer',
        'order'        => 'integer',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    protected const FOREIGN_KEY_NAME = 'block_id';

    public static function foreignKeyName()
    {
        return Block::FOREIGN_KEY_NAME;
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
            'settings'      => null,
            'step'          => null,
            'component'     => null,
            'space'         => null,
            'subscriptions' => null,
            'listeners'     => null,
        ];
    }

    public function settings()
    {
        return $this->hasMany("$this->modelPath\Setting");
    }

    public function step()
    {
        return $this->belongsTo("$this->modelPath\Step");
    }

    public function component()
    {
        return $this->belongsTo("$this->modelPath\Component");
    }

    public function space()
    {
        return $this->belongsTo("$this->modelPath\Space");
    }

    public function subscriptions()
    {
        $customTable = "{$this->prefix()}block_{$this->prefix()}subscription";

        return $this->belongsToMany("$this->modelPath\Subscription", $customTable);
    }

    public function listeners()
    {
        return $this->morphMany("$this->modelPath\Listener", "listenerable");
    }
}
