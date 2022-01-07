<?php

namespace App\Models\Flex;

class Method extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}methods';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['arguments'];

    protected $casts = [
        'id'              => 'integer',
        'methodable_id'   => 'integer',
        'methodable_type' => 'string',
        'method_type_id'  => 'integer',
        'arguments'       => 'object',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

    protected const FOREIGN_KEY_NAME = 'method_id';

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
            'methodType' => 'method-type',
        ];
    }

    public function methodable()
    {
        return $this->morphTo();
    }

    public function methodType()
    {
        return $this->belongsTo("$this->modelPath\MethodType");
    }
}
