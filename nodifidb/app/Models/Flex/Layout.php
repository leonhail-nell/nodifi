<?php

namespace App\Models\Flex;

class Layout extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}layouts';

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

    protected const FOREIGN_KEY_NAME = 'layout_id';

    public static function foreignKeyName()
    {
        return Layout::FOREIGN_KEY_NAME;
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
            'steps'  => null,
            'spaces' => null,
        ];
    }

    public function steps()
    {
        return $this->hasMany("$this->modelPath\Step");
    }

    public function spaces()
    {
        $customTable = $this->prefix().'layout_space';

        return $this->belongsToMany("$this->modelPath\Space", $customTable);
    }
}
