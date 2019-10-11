<?php

namespace App\Models;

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

    public function application()
    {
        return $this->belongsTo('\App\Models\Application');
    }

    public function businesses()
    {
        return $this->morphedByMany('App\Models\Business', 'addressable'); // dave note: businesses dont need the pivot data
    }

    public function references()
    {
        return $this->hasMany('\App\Models\Reference');
    }

    public function assets()
    {
        return $this->hasMany('\App\Models\Asset');
    }

    public function expenses()
    {
        return $this->hasMany('\App\Models\Expense');
    }

    public function incomes()
    {
        return $this->hasMany('\App\Models\Income');
    }

    public function occupancies()
    {
        return $this->hasMany('\App\Models\Occupancy');
    }


}
