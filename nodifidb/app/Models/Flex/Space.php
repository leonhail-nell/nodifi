<?php

namespace App\Models\Flex;

class Space extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}spaces';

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

    protected const FOREIGN_KEY_NAME = 'space_id';

    public static function foreignKeyName()
    {
        return Space::FOREIGN_KEY_NAME;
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
            'blocks'  => null,
            'layouts' => null,
        ];
    }

    public function blocks()
    {
        return $this->hasMany("$this->modelPath\Block");
    }

    public function layouts()
    {
        $customTable = $this->prefix().'layout_space';

        return $this->belongsToMany("$this->modelPath\Layout", $customTable);
    }
}
