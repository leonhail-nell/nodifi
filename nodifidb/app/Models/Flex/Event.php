<?php

namespace App\Models\Flex;

class Event extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}events';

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

    protected const FOREIGN_KEY_NAME = 'event_id';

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
            'listeners' => null,
        ];
    }

    public function listeners()
    {
        return $this->hasMany("$this->modelPath\Listener");
    }

}
