<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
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
        'lead_purpose_pvid'=>'integer',
        'lead_loan_amount'=>'decimal',
        'client_ideal_repayment'=>'decimal',
        'requested_payment_frequency_pvid'=>'integer',
        'quoted_lender_selection'=>'string',
        'quoted_term_months_pvid'=>'integer',
        'quoted_monthly_payments'=>'decimal',
        'quoted_payment_terms'=>'string',
        'quoted_naf'=>'decimal',
        'quoted_balloon'=>'decimal',
        'quoted_base_rate'=>'integer',
        'quoted_customer_rate'=>'integer',
        'quoted_broker_commission_inc_gst'=>'decimal',
        'quoted_bank_fees'=>'decimal',
        'quoted_broker_fee'=>'decimal',
        'quoted_account_fee'=>'decimal',
        'submission_comments'=>'string',
        'sale_type_pvid'=>'integer',
        'sum_purchase_price'=>'decimal',
        'created_at'=>'datetime',
        'updated_at'=>'datetime',
    ];
    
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
     * Return businesses attached as children to this loan
     */
    public function businesses()
    {
        return $this->morphToMany('\App\Business', 'businessable')
            ->withPivot('role_id');
    }
    
    /**
     * Return people attached as children to this loan
     */
    public function people()
    {
        return $this->morphToMany('\App\Person', 'personable')
            ->withPivot('role_id');
    }
    
    /**
     * Return references attached as children to this loan
     */
    public function references()
    {
        return $this->morphToMany('\App\Reference', 'referenceable')
            ->withPivot('role_id');
    }
}
