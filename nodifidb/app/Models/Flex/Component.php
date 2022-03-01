<?php

namespace App\Models\Flex;

class Component extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}components';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name'];

    protected $casts = [
        'id'           => 'integer',
        'name'         => 'string',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    protected const FOREIGN_KEY_NAME = 'component_id';

    public static function foreignKeyName()
    {
        return Component::FOREIGN_KEY_NAME;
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
            'blocks' => null,
        ];
    }

    public function blocks()
    {
        return $this->hasMany("$this->modelPath\Block");
    }
}
