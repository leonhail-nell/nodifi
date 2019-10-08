<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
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
        'street_number'=>'string',
        'street_name'=>'string',
        'street_type'=>'string',
        'suburb'=>'string',
        'state_pvid'=>'integer',
        'postcode'=>'string',
        'country_pvid'=>'integer',
        'location_id'=>'integer',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
    ];
    
    /**
     * Return people attached to this address
     */
     
     // dave note: there's no longer any direct relationship between people and addresses. Relationships now defined via 'occupancies' middle-man object
     
    // public function people()
    // {
    //     return $this->morphedByMany('App\Person', 'addressable')
    //         ->withPivot('start_date', 'end_date', 'residential_situation_pvid');
    // }
    
    public function application()
    {
        return $this->belongsTo('\App\Application');
    }
    
    /**
     * Return businesses attached to this address
     */
    public function businesses()
    {
        return $this->morphedByMany('App\Business', 'addressable'); // dave note: businesses dont need the pivot data
    }

    public function assets()
    {
        return $this->hasMany('\App\Asset');
    }
    
    public function expenses()
    {
        return $this->hasMany('\App\Expense');
    }
    
    public function incomes()
    {
        return $this->hasMany('\App\Income');
    }
    
    public function occupancies()
    {
        return $this->hasMany('\App\Occupancy');
    }
    

}
