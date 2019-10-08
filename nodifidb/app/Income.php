<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Income extends Model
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
        'lead_employment_type_pvid'=>'integer',
        'lead_income_type_pvid'=>'integer',
        'abn'=>'string',
        'additional_notes'=>'string',
        'benefit_amount'=>'decimal',
        'bonus_monthly_net'=>'decimal',
        'business_address_id'=>'integer',
        'business_name'=>'string',
        'commission_monthly_net'=>'decimal',
        'contact_person_direct_mobile'=>'string',
        'depreciation'=>'decimal',
        'employer_address_id'=>'integer',
        'employer_name'=>'string',
        'employment_contact_person'=>'string',
        'employment_job_status_pvid'=>'integer',
        'employment_on_probation_pvid'=>'integer',
        'gross_annual_income'=>'decimal',
        'income_additional_comments'=>'string',
        'income_period_pvid'=>'integer',
        'investment_income'=>'decimal',
        'investment_property_address_id'=>'integer',
        'job_title'=>'string',
        'lead_employment_situation_pvid'=>'integer',
        'nature_of_business'=>'string',
        'net_income'=>'decimal',
        'net_monthly_amount'=>'decimal',
        'net_standard_pay'=>'decimal',
        'no_income_reason_pvid'=>'integer',
        'other_benefit_description'=>'string',
        'overtime_pay_monthly_net'=>'decimal',
        'profit_before_tax_annual'=>'decimal',
        'reporting_period_pvid'=>'integer',
        'revenue'=>'decimal',
        'same_industry_pvid'=>'integer',
        'self_employed_date_registered_abn'=>'datetime:Y-m-d',
        'self_employed_date_registered_gst'=>'datetime:Y-m-d',
        'self_employed_gst_registered_pvid'=>'integer',
        'work_allowance_net_monthly'=>'decimal',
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
        return $this->morphedByMany('\App\Business', 'incomeable');
    }
    
    /**
     * Return people attached
     */
    
    public function people()
    {
        return $this->morphedByMany('\App\Person', 'incomeable');
    }
    
    /**
     * Return addresses attached
     */
    
    public function address()
    {
        return $this->belongsTo('\App\Address');
    }
    
}
