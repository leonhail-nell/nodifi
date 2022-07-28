<?php

namespace App\Models\Flex;

class Tag extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}tags';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [/* 'step_id', 'omponent_id', 'space_id',  */'name', 'order'];

    protected $casts = [
        'id'           => 'integer',
        'name'         => 'string',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    protected const FOREIGN_KEY_NAME = 'tag_id';

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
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
            'flows' => null,
        ];
    }

    public function flows()
    {
        $customTable = "{$this->prefix()}flow_{$this->prefix()}tag";

        return $this->belongsToMany("$this->modelPath\Flow", $customTable);
    }
}
