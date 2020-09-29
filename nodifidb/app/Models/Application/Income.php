<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Income extends Model
{
    protected $fillable = [
        'kind_id',
        'lead_employment_type',
        'lead_income_type',
        'abn',
        'additional_notes',
        'benefit_amount',
        'bonus_monthly_net',
        'business_name',
        'commission_monthly_net',
        'contact_person_direct_mobile',
        'depreciation',
        'employer_name',
        'employment_contact_person',
        'employment_job_status',
        'employment_on_probation',
        'gross_annual_income',
        'income_additional_comments',
        'income_period',
        'investment_income',
        'job_title',
        'lead_employment_situation',
        'nature_of_business',
        'net_income',
        'net_monthly_amount',
        'net_standard_pay',
        'no_income_reason',
        'other_benefit_description',
        'overtime_pay_monthly_net',
        'profit_before_tax_annual',
        'reporting_period',
        'revenue',
        'same_industry',
        'self_employed_date_registered_abn',
        'self_employed_date_registered_gst',
        'self_employed_gst_registered',
        'work_allowance_net_monthly',
        'estimated_term_in_months',
        'estimated_gap_before_in_weeks',
        'start_date',
        'end_date',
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
        'kind_id'                           => 'integer',
        'lead_employment_type'              => 'string',
        'lead_income_type'                  => 'string',
        'abn'                               => 'string',
        'additional_notes'                  => 'string',
        'benefit_amount'                    => 'double',
        'bonus_monthly_net'                 => 'double',
        'business_name'                     => 'string',
        'commission_monthly_net'            => 'double',
        'contact_person_direct_mobile'      => 'string',
        'depreciation'                      => 'double',
        'employer_name'                     => 'string',
        'employment_contact_person'         => 'string',
        'employment_job_status'             => 'string',
        'employment_on_probation'           => 'string',
        'end_date'                          => 'datetime:Y-m-d',
        'gross_annual_income'               => 'double',
        'income_additional_comments'        => 'string',
        'income_period'                     => 'string',
        'income_situation'                  => 'string',
        'investment_income'                 => 'double',
        'job_title'                         => 'string',
        'lead_employment_situation'         => 'string',
        'nature_of_business'                => 'string',
        'net_income'                        => 'double',
        'net_monthly_amount'                => 'double',
        'net_standard_pay'                  => 'double',
        'no_income_reason'                  => 'string',
        'other_benefit_description'         => 'string',
        'overtime_pay_monthly_net'          => 'double',
        'profit_before_tax_annual'          => 'double',
        'reporting_period'                  => 'string',
        'revenue'                           => 'double',
        'same_industry'                     => 'string',
        'self_employed_date_registered_abn' => 'datetime:Y-m-d',
        'self_employed_date_registered_gst' => 'datetime:Y-m-d',
        'self_employed_gst_registered'      => 'string',
        'estimated_term_in_months'          => 'integer',
        'estimated_gap_before_in_weeks'     => 'integer',
        'start_date'                        => 'datetime:Y-m-d',
        'work_allowance_net_monthly'        => 'double',
        'estimated_term_in_months'			=> 'integer',
        'estimated_gap_before_in_weeks'		=> 'integer',
        'start_date'                        => 'datetime:Y-m-d',
        'end_date'           	            => 'datetime:Y-m-d',
        'created_at'                        => 'datetime',
        'updated_at'                        => 'datetime',
    ];

    // default `type`
    public $type = 'incomes';
    // base `route`
    public $baseRoute = 'incomes';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'income_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application' => null,
            'businesses'  => null,
            'people'      => null,
            'address'     => null,
            'assets'      => null,
            'kind'        => null,
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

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

    /**
     * Return validations attached
     */

    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }

    /**
     * Return kind attached
     */

    public function kind()
    {
        return $this->belongsTo('\App\Models\Application\Kind');
    }

    public static function foreignKeyName()
    {
        return Income::FOREIGN_KEY_NAME;
    }
}
