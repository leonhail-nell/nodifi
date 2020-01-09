<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Income extends Model
{
    protected $fillable = [
        'type_id',
        'lead_employment_type_pvid',
        'lead_income_type_pvid',
        'abn',
        'additional_notes',
        'benefit_amount',
        'bonus_monthly_net',
        'business_address_id',
        'business_name',
        'commission_monthly_net',
        'contact_person_direct_mobile',
        'depreciation',
        'employer_address_id',
        'employer_name',
        'employment_contact_person',
        'employment_job_status_pvid',
        'employment_on_probation_pvid',
        'gross_annual_income',
        'income_additional_comments',
        'income_period_pvid',
        'investment_income',
        'investment_property_address_id',
        'job_title',
        'lead_employment_situation_pvid',
        'nature_of_business',
        'net_income',
        'net_monthly_amount',
        'net_standard_pay',
        'no_income_reason_pvid',
        'other_benefit_description',
        'overtime_pay_monthly_net',
        'profit_before_tax_annual',
        'reporting_period_pvid',
        'revenue',
        'same_industry_pvid',
        'self_employed_date_registered_abn',
        'self_employed_date_registered_gst',
        'self_employed_gst_registered_pvid',
        'work_allowance_net_monthly',
    ];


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
        'id'                                => 'integer',
        'type_id'                           => 'integer',
        'lead_employment_type_pvid'         => 'integer',
        'lead_income_type_pvid'             => 'integer',
        'abn'                               => 'string',
        'additional_notes'                  => 'string',
        'benefit_amount'                    => 'double',
        'bonus_monthly_net'                 => 'double',
        'business_address_id'               => 'integer',
        'business_name'                     => 'string',
        'commission_monthly_net'            => 'double',
        'contact_person_direct_mobile'      => 'string',
        'depreciation'                      => 'double',
        'employer_address_id'               => 'integer',
        'employer_name'                     => 'string',
        'employment_contact_person'         => 'string',
        'employment_job_status_pvid'        => 'integer',
        'employment_on_probation_pvid'      => 'integer',
        'gross_annual_income'               => 'double',
        'income_additional_comments'        => 'string',
        'income_period_pvid'                => 'integer',
        'investment_income'                 => 'double',
        'investment_property_address_id'    => 'integer',
        'job_title'                         => 'string',
        'lead_employment_situation_pvid'    => 'integer',
        'nature_of_business'                => 'string',
        'net_income'                        => 'double',
        'net_monthly_amount'                => 'double',
        'net_standard_pay'                  => 'double',
        'no_income_reason_pvid'             => 'integer',
        'other_benefit_description'         => 'string',
        'overtime_pay_monthly_net'          => 'double',
        'profit_before_tax_annual'          => 'double',
        'reporting_period_pvid'             => 'integer',
        'revenue'                           => 'double',
        'same_industry_pvid'                => 'integer',
        'self_employed_date_registered_abn' => 'datetime:Y-m-d',
        'self_employed_date_registered_gst' => 'datetime:Y-m-d',
        'self_employed_gst_registered_pvid' => 'integer',
        'work_allowance_net_monthly'        => 'double',
        'created_at'                        => 'datetime',
        'updated_at'                        => 'datetime',
    ];

    // default `type`
    public $type = 'incomes';
    // base `route`
    public $baseRoute = 'incomes';
    // foreign key name
    const FOREIGN_KEY_NAME = 'income_id';

    /**
     * Return Application attached
     */

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    /**
     * Return businesses attached
     */

    public function businesses()
    {
        return $this->morphedByMany('\App\Models\Application\Business', 'incomeable');
    }

    /**
     * Return people attached
     */

    public function people()
    {
        return $this->morphedByMany('\App\Models\Application\Person', 'incomeable');
    }

    /**
     * Return addresses attached
     */

    public function address()
    {
        return $this->belongsTo('\App\Models\Application\Address');
    }

    /**
     * Return assets attached
     */

    public function assets()
    {
        return $this->morphToMany('\App\Models\Application\Asset', 'assetable');
    }

    public static function getRelated()
    {
        return [
        ];
    }
}
