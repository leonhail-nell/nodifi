<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Occupancy extends Model
{
     /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'bigInteger';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'=>'integer',
        'start_date'=>'datetime:Y-m-d',
        'end_date'=>'datetime:Y-m-d',
        'residential_situation_pvid'=>'integer',
        'situation_pvid'=>'integer',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
    ];
    
    public function application()
    {
        return $this->belongsTo('\App\Application');
    }
    
    public function address()
    {
        return $this->belongsTo('\App\Address');
    }
    
    public function person()
    {
        return $this->belongsTo('\App\Person');
    }
}
