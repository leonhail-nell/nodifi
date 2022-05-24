<?php

namespace App\Models\Flex;

class MethodType extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}method_types';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['client', 'side', 'name'];

    protected $casts = [
        'id'         => 'integer',
        'side'       => 'string',
        'name'       => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected const FOREIGN_KEY_NAME = 'method_type_id';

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
            'methods' => null,
        ];
    }

    public function methods()
    {
        return $this->hasMany("$this->modelPath\Method");
    }
}
