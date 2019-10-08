<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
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
        'type_id'=>'integer',
        'address_id'=>'integer',
        'asset_description'=>'string',
        'asset_value'=>'decimal',
        'bank_account_name'=>'string',
        'bank_account_number'=>'string',
        'bsb_number'=>'string',
        'being_refinanced_pvid'=>'integer',
        'being_sold_traded_pvid'=>'integer',
        'covered_by_insurance_pvid'=>'integer',
        'description_other'=>'string',
        'financial_institution_pvid'=>'integer',
        'make'=>'string',
        'model'=>'string',
        'other_institution'=>'string',
        'year_of_manufacture'=>'string',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
    ];
    
    /**
     * Return Application attached
     */
    
    public function application()
    {
        return $this->belongsTo('\App\Application');
    }
    
    /**
     * Return link attached to this ID
     */
     
    // dave note: 'links' should be 'link' (hasOne is non-plural) BUT 'link' may be a reserved word conflict in php. Will need to test
    
    public function links()
    {
        return $this->hasOne('\App\Link', 'asset_id', 'id');
    }
    
    /**
     * Return businesses attached
     */
    
    public function businesses()
    {
        return $this->morphedByMany('\App\Business', 'assetable');
    }
    
    /**
     * Return people attached
     */
    
    public function people()
    {
        return $this->morphedByMany('\App\Person', 'assetable');
    }
    
    /**
     * Return addresses attached
     */
    
    public function address()
    {
        return $this->belongsTo('\App\Address');
    }
    
}
