<?php

namespace App\Models\Flex;

class Setting extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}settings';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [/* 'block_id', */ 'name', 'value', 'context'];

    protected $casts = [
        'id'                 => 'integer',
        'block_id'           => 'integer',
        'name'               => 'string',
        'value'              => 'string',
        'context'            => 'string',
        'created_at'         => 'datetime',
        'updated_at'         => 'datetime',
    ];

    protected const FOREIGN_KEY_NAME = 'setting_id';

    public static function foreignKeyName()
    {
        return Setting::FOREIGN_KEY_NAME;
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
            'block'         => null,
            'listeners'     => null,
        ];
    }

    public function block()
    {
        return $this->belongsTo("$this->modelPath\Block");
    }

    public function listeners()
    {
        return $this->morphMany("$this->modelPath\Listener", "listenerable");
    }
}
