<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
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
        'lead_expense_type_pvid'=>'integer',
        'expense_group_pvid'=>'integer',
        'payment_amount'=>'decimal',
        'payment_frequency_pvid'=>'integer',
        'financial_institution_pvid'=>'integer',
        'other_institution'=>'string',
        'to_be_paid_out_pvid'=>'integer',
        'address_id'=>'integer',
        'living_food_and_clothing'=>'decimal',
        'living_transport'=>'decimal',
        'living_utilities_and_rates'=>'decimal',
        'living_lifestyle'=>'decimal',
        'living_tv_and_communications'=>'decimal',
        'living_child_care_fees'=>'decimal',
        'living_family_maintenance'=>'decimal',
        'living_insurance'=>'decimal',
        'living_education'=>'decimal',
        'living_other_living_expenses'=>'decimal',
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
        return $this->morphedByMany('\App\Business', 'expenseable');
    }
    
    /**
     * Return people attached
     */
    
    public function people()
    {
        return $this->morphedByMany('\App\Person', 'expenseable');
    }
    
    /**
     * Return addresses attached
     */
    
    public function address()
    {
        return $this->belongsTo('\App\Address');
    }
    
}
