<?php

namespace App\Models\Flex;

class State extends FlexModel
{
    protected const FOREIGN_KEY_NAME = 'state_id';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}states';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [];

    protected $casts = [
        'id' => 'integer',
        'step_id' => 'integer',
        'state_type_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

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
            'step' => null,
            'stateType' => 'state-type',
        ];
    }

    public function step()
    {
        return $this->belongsTo(Step::class);
    }

    public function stateType()
    {
        return $this->belongsTo(StateType::class);
    }

    public function methods()
    {
        return $this->morphMany(Method::class, 'methodable');
    }
}
