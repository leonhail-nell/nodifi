<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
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
        'business_legal_name'=>'string',
        'abn_number'=>'string',
        'acn_number'=>'string',
        'business_phone_number'=>'string',
        'registered_business_name'=>'string',
        'nature_of_business'=>'string',
        'date_registered_abn'=>'datetime:Y-m-d',
        'date_registered_gst'=>'datetime:Y-m-d',
        'gst_registered_pvid'=>'integer',
        'deposit_available_pvid'=>'integer',
        'last_tax_return_available_pvid'=>'integer',
        'cash_flow_forecast_available_pvid'=>'integer',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
    ];
    
    /**
     * Return application this business belongs to
     */
    public function application()
    {
        return $this->belongsTo('\App\Application');
    }
      
/*
	// dave note : disabling this for now. Thinking we will just store types as strings. Will be subject to testing.
	
    public function type()
    {
        return $this->belongsTo('\App\Type');
    }
*/

    /**
     * Return addresses attached
     */
    public function addresses()
    {
        return $this->morphToMany('\App\Address', 'addressable')
            ->withPivot('start_date', 'end_date', 'residential_situation_pvid');
    }
    
    /**
     * Return incomes attached
     */
    public function incomes()
    {
        return $this->morphToMany('\App\Income', 'incomeable')
            ->withPivot('start_date', 'end_date', 'situation_pvid');
    }
    
    /**
     * Return assets attached
     */
    public function assets()
    {
        return $this->morphToMany('\App\Asset', 'assetable');
    }
    
    /**
     * Return liabilities attached
     */
    public function liabilities()
    {
        return $this->morphToMany('\App\Liability', 'liabilityable');
    }
    
    /**
     * Return expenses attached
     */
    public function expenses()
    {
        return $this->morphToMany('\App\Expense', 'expenseable');
    }
    
    /**
     * Return people attached as children to this business
     */
    public function people()
    {
        return $this->morphToMany('\App\Person', 'personable')
            ->withPivot('role_id');
    }
    
    /**
     * Return businesses attached as children to this business
     */
    public function businesses()
    {
        return $this->morphToMany('\App\Business', 'businessable')
            ->withPivot('role_id');
    }
    /**
     * Return businesses attached as parents to this business
     */
    public function parentBusinesses()
    {
        return $this->morphedByMany('\App\Business', 'businessable')
            ->withPivot('role_id');
    }
    
    /**
     * Return loans attached as parents to this person
     */
    public function parentLoans()
    {
        return $this->morphedByMany('\App\Loan', 'businessable')
            ->withPivot('role_id');
    }
    
    
}
