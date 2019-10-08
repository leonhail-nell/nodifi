<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Liability extends Model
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
        'amount_financed'=>'decimal',
        'amount_owing'=>'decimal',
        'credit_limit'=>'decimal',
        'description_other'=>'string',
        'end_date'=>'datetime:Y-m-d',
        'financial_institution_pvid'=>'integer',
        'interest_rate'=>'decimal',
        'liability_description'=>'string',
        'loan_account_number'=>'string',
        'mortgage_structure_pvid'=>'integer',
        'other_institution'=>'string',
        'to_be_paid_out_pvid'=>'integer',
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
        return $this->morphedByMany('\App\Business', 'liabilityable');
    }
    
    /**
     * Return people attached
     */
    
    public function people()
    {
        return $this->morphedByMany('\App\Person', 'liabilityable');
    }
    
}
