<?php

namespace App\Models\Flex;

class StateType extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}state_types';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name'];

    protected $casts = [
        'id'         => 'integer',
        'name'       => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected const FOREIGN_KEY_NAME = 'state_type_id';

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
            'states' => null,
        ];
    }

    public function states()
    {
        return $this->hasMany("$this->modelPath\State");
    }
}
