<?php

namespace App\Models\Flex;

class Listener extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}listeners';
   

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [];

    protected $casts = [
        'id'                        => 'integer',
        'listenerable_id'           => 'integer',
        'listenerable_type'         => 'string',
        'event_id'                  => 'integer',
        'method_id'                 => 'integer',
    ];

    protected const FOREIGN_KEY_NAME = 'listener_id';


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
            'step'    => null,
            'method'  => null,
            'event'   => null,
            'block'   => null,
            'setting' => null
        ];
    }

    public function event() {
        return $this->belongsTo('\App\Models\Application\Event');
    }

    public function step()
    {
        return $this->belongsTo("$this->modelPath\Step");
    }


    public function setting()
    {
        return $this->belongsTo("$this->modelPath\Setting");
    }

    public function block()
    {
        return $this->belongsTo("$this->modelPath\Block");
    }

    public function listenerables()
    {
        return $this->morphTo();
    }

    public function method()
    {
       return $this->morphMany("$this->modelPath\Method", 'methodable');
    }


}
